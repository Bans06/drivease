<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Driver;
use App\Models\Invoice;
use App\Models\Setting;
use App\Models\Vehicle;
use App\Notifications\BookingNotification;
use App\Support\RentalEstimate;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BookingController extends Controller
{
    public function store(Request $request, Vehicle $vehicle): RedirectResponse
    {
        abort_unless($vehicle->status === 'available', 404);

        $data = $request->validate([
            'starts_at' => ['required', 'date', 'after:now'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'pickup_location' => ['required', 'string', 'max:160'],
            'dropoff_location' => ['required', 'string', 'max:160'],
            'passengers' => ['required', 'integer', 'min:1', 'max:99'],
            'with_driver' => ['nullable', 'boolean'],
        ]);

        if ((int) $data['passengers'] > $vehicle->seats) {
            throw ValidationException::withMessages(['passengers' => 'This vehicle has '.$vehicle->seats.' seats. Choose a smaller group or another vehicle.']);
        }
        if (! $vehicle->self_drive && ! $request->boolean('with_driver')) {
            throw ValidationException::withMessages(['with_driver' => 'This vehicle is available with a chauffeur only.']);
        }
        if ($request->boolean('with_driver') && ! $vehicle->chauffeur_available) {
            throw ValidationException::withMessages(['with_driver' => 'A chauffeur is not available for this vehicle.']);
        }

        $startsAt = Carbon::parse($data['starts_at']);
        $endsAt = Carbon::parse($data['ends_at']);
        $booking = DB::transaction(function () use ($request, $vehicle, $data, $startsAt, $endsAt): Booking {
            $lockedVehicle = Vehicle::query()->lockForUpdate()->findOrFail($vehicle->id);

            $overlap = Booking::query()
                ->where('vehicle_id', $lockedVehicle->id)
                ->whereIn('status', ['pending', 'confirmed'])
                ->where('starts_at', '<', $endsAt)
                ->where('ends_at', '>', $startsAt)
                ->exists();
            if ($overlap) {
                throw ValidationException::withMessages(['availability' => 'Those dates are no longer available. Please choose another time.']);
            }

            $driver = null;
            if ($request->boolean('with_driver')) {
                $availableDrivers = Driver::query()
                    ->where('is_available', true)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();
                foreach ($availableDrivers as $candidate) {
                    $driverOverlap = Booking::query()
                        ->where('driver_id', $candidate->id)
                        ->whereIn('status', ['pending', 'confirmed'])
                        ->where('starts_at', '<', $endsAt)
                        ->where('ends_at', '>', $startsAt)
                        ->lockForUpdate()
                        ->exists();
                    if (! $driverOverlap) {
                        $driver = $candidate;
                        break;
                    }
                }

                if (! $driver) {
                    throw ValidationException::withMessages(['with_driver' => 'No chauffeur is free for those dates. Choose self-drive or another time.']);
                }
            }

            $driverDailyFee = $driver ? max((float) $lockedVehicle->chauffeur_daily_fee, (float) $driver->daily_fee) : 0;
            $estimate = RentalEstimate::between($startsAt, $endsAt, (float) $lockedVehicle->daily_rate, $driverDailyFee);

            $booking = Booking::create([
                'user_id' => $request->user()->id,
                'vehicle_id' => $lockedVehicle->id,
                'driver_id' => $driver?->id,
                'booking_number' => 'DE-'.Str::upper(Str::random(8)),
                'confirmation_code' => Str::upper(Str::random(10)),
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
                'pickup_location' => $data['pickup_location'],
                'dropoff_location' => $data['dropoff_location'],
                'passengers' => $data['passengers'],
                'with_driver' => (bool) $driver,
                'status' => 'pending',
                'rental_days' => $estimate['days'],
                'vehicle_rate' => $estimate['vehicle_subtotal'],
                'driver_fee' => $estimate['driver_fee'],
                'deposit' => $lockedVehicle->deposit,
                'total_price' => $estimate['rental_total'],
            ]);

            if ($estimate['driver_fee'] > 0) {
                $booking->services()->create([
                    'name' => 'Chauffeur service',
                    'quantity' => $estimate['days'],
                    'unit_price' => $driverDailyFee,
                ]);
            }

            return $booking;
        }, attempts: 3);

        $vehicle->increment('popularity_count');
        $request->user()->notify(new BookingNotification($booking, 'Your reservation request has been received and is waiting for staff confirmation.'));

        return redirect()->route('bookings.show', $booking)->with('success', 'Your reservation request is in. The team will confirm it shortly.');
    }

    public function show(Request $request, Booking $booking): View
    {
        $user = $request->user();
        $canManage = in_array($user->role, ['administrator', 'vehicle_manager'], true);
        $isAssignedDriver = $user->role === 'driver' && $booking->driver?->user_id === $user->id;
        abort_unless($user->id === $booking->user_id || $canManage || $isAssignedDriver, 403);

        $booking->load(['vehicle.category', 'driver.user', 'payments', 'services']);
        $qrCode = QrCode::format('svg')->size(150)->margin(1)->generate(route('bookings.confirmation', $booking));

        return view('bookings.show', compact('booking', 'qrCode'));
    }

    public function confirmation(Request $request, Booking $booking): View
    {
        abort_unless($request->user()->id === $booking->user_id || $request->user()->role === 'administrator', 403);
        $booking->load(['vehicle.category', 'user']);

        return view('bookings.confirmation', compact('booking'));
    }

    public function invoice(Request $request, Booking $booking)
    {
        abort_unless($request->user()->id === $booking->user_id || $request->user()->role === 'administrator', 403);

        $invoice = Invoice::query()->firstOrCreate(
            ['booking_id' => $booking->id],
            ['invoice_number' => 'INV-'.$booking->booking_number, 'issued_at' => now()],
        );
        $booking->load(['vehicle', 'user', 'driver.user', 'services']);
        $pdf = Pdf::loadView('bookings.invoice', compact('booking', 'invoice'));

        return $pdf->download($invoice->invoice_number.'.pdf');
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($request->user()->id === $booking->user_id, 403);
        abort_unless(in_array($booking->status, ['pending', 'confirmed'], true), 409, 'This reservation can no longer be cancelled.');

        $cancellationHours = (int) (Setting::query()->where('key', 'cancellation_hours')->value('value')
            ?? config('rental.cancellation_hours', 24));
        if ($booking->status === 'confirmed' && $booking->starts_at->lessThanOrEqualTo(now()->addHours($cancellationHours))) {
            throw ValidationException::withMessages(['cancellation' => 'This confirmed booking is inside the cancellation window. Contact the rental team for help.']);
        }

        $booking->update([
            'status' => 'cancelled',
            'cancellation_reason' => $request->string('reason')->limit(500)->toString() ?: 'Cancelled by customer',
        ]);
        $booking->user->notify(new BookingNotification($booking, 'Your reservation was cancelled.'));

        return back()->with('success', 'Your pending reservation has been cancelled.');
    }
}
