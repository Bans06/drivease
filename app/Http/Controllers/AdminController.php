<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Driver;
use App\Models\Location;
use App\Models\Payment;
use App\Models\Review;
use App\Models\Setting;
use App\Models\User;
use App\Models\Vehicle;
use App\Notifications\BookingNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $metrics = [
            'vehicles' => Vehicle::count(),
            'active_bookings' => Booking::whereIn('status', ['pending', 'confirmed'])->count(),
            'customers' => User::where('role', 'customer')->count(),
            'pending_payments' => Payment::where('status', 'pending')->count(),
        ];
        [$yearExpression, $monthExpression] = match (DB::connection()->getDriverName()) {
            'sqlite' => ["strftime('%Y', updated_at)", "strftime('%m', updated_at)"],
            'mysql' => ['YEAR(updated_at)', 'MONTH(updated_at)'],
            'pgsql' => ['EXTRACT(YEAR FROM updated_at)', 'EXTRACT(MONTH FROM updated_at)'],
            default => throw new \LogicException('Monthly revenue reporting is not supported by this database driver.'),
        };
        $monthlyRevenue = Booking::query()
            ->where('status', 'completed')
            ->where('updated_at', '>=', now()->subMonths(5)->startOfMonth())
            ->selectRaw("$yearExpression as year, $monthExpression as month, SUM(total_price) as total")
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();
        $recentBookings = Booking::with(['user', 'vehicle'])->latest()->limit(8)->get();

        return view('admin.dashboard', compact('metrics', 'monthlyRevenue', 'recentBookings'));
    }

    public function vehicles(): View
    {
        return view('admin.vehicles.index', ['vehicles' => Vehicle::with(['category', 'location'])->latest()->paginate(12)]);
    }

    public function createVehicle(): View
    {
        return view('admin.vehicles.form', ['vehicle' => new Vehicle(), 'categories' => Category::orderBy('name')->get(), 'locations' => Location::orderBy('name')->get()]);
    }

    public function storeVehicle(Request $request): RedirectResponse
    {
        $data = $this->validatedVehicle($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        Vehicle::create($data);

        return redirect()->route('admin.vehicles.index')->with('success', 'Vehicle added to the fleet.');
    }

    public function editVehicle(Vehicle $vehicle): View
    {
        return view('admin.vehicles.form', ['vehicle' => $vehicle, 'categories' => Category::orderBy('name')->get(), 'locations' => Location::orderBy('name')->get()]);
    }

    public function updateVehicle(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $data = $this->validatedVehicle($request);
        $data['slug'] = $vehicle->name !== $data['name'] ? $this->uniqueSlug($data['name'], $vehicle->id) : $vehicle->slug;
        $vehicle->update($data);

        return redirect()->route('admin.vehicles.index')->with('success', 'Vehicle details saved.');
    }

    public function destroyVehicle(Vehicle $vehicle): RedirectResponse
    {
        if ($vehicle->bookings()->exists()) {
            return back()->withErrors(['vehicle' => 'This vehicle has reservation history and cannot be deleted. Mark it unavailable instead.']);
        }

        $vehicle->delete();

        return redirect()->route('admin.vehicles.index')->with('success', 'Vehicle removed from the fleet.');
    }

    public function bookings(Request $request): View
    {
        $bookings = Booking::with(['user', 'vehicle', 'driver.user'])
            ->when($request->query('status'), fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.bookings', compact('bookings'));
    }

    public function updateBooking(Request $request, Booking $booking): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:confirmed,completed,cancelled'],
            'cancellation_reason' => ['nullable', 'string', 'max:500'],
        ]);
        if ($data['status'] === 'confirmed' && $booking->status !== 'pending') {
            return back()->withErrors(['status' => 'Only pending requests can be confirmed.']);
        }
        if ($data['status'] === 'completed' && $booking->status !== 'confirmed') {
            return back()->withErrors(['status' => 'Only confirmed bookings can be completed.']);
        }
        if ($data['status'] === 'cancelled' && ! in_array($booking->status, ['pending', 'confirmed'], true)) {
            return back()->withErrors(['status' => 'This booking can no longer be cancelled.']);
        }

        $booking->update([
            'status' => $data['status'],
            'cancellation_reason' => $data['status'] === 'cancelled' ? ($data['cancellation_reason'] ?: 'Cancelled by staff') : null,
        ]);
        $booking->user->notify(new BookingNotification($booking, 'Your booking status is now '.$data['status'].'.'));

        return back()->with('success', 'Booking status updated.');
    }

    public function categories(): View
    {
        return view('admin.categories', ['categories' => Category::withCount('vehicles')->orderBy('name')->get()]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);
        Category::create([...$data, 'slug' => $this->uniqueCategorySlug($data['name'])]);

        return back()->with('success', 'Vehicle category added.');
    }

    public function updateCategory(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', 'unique:categories,name,'.$category->id],
            'description' => ['nullable', 'string', 'max:500'],
        ]);
        $category->update([...$data, 'slug' => $category->name !== $data['name']
            ? $this->uniqueCategorySlug($data['name'], $category->id)
            : $category->slug]);

        return back()->with('success', 'Vehicle category updated.');
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        if ($category->vehicles()->exists()) {
            return back()->withErrors(['category' => 'Move or remove this category’s vehicles before deleting it.']);
        }
        $category->delete();

        return back()->with('success', 'Vehicle category removed.');
    }

    public function payments(): View
    {
        return view('admin.payments', ['payments' => Payment::with(['booking.user', 'booking.vehicle'])->latest()->paginate(15)]);
    }

    public function storePayment(Request $request, Booking $booking): RedirectResponse
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'gt:0', 'max:99999999'],
            'method' => ['required', 'in:cash,bank_transfer,other'],
            'status' => ['required', 'in:pending,verified'],
            'reference' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);
        $verifiedBefore = (float) $booking->payments()->where('status', 'verified')->sum('amount');
        Payment::create([
            ...$data,
            'booking_id' => $booking->id,
            'recorded_by' => $request->user()->id,
            'paid_at' => $data['status'] === 'verified' ? now() : null,
        ]);

        $verifiedTotal = $verifiedBefore + ($data['status'] === 'verified' ? (float) $data['amount'] : 0);
        $expectedTotal = (float) $booking->total_price + (float) $booking->deposit;
        $booking->update(['payment_status' => $verifiedTotal >= $expectedTotal ? 'paid' : ($verifiedTotal > 0 ? 'partial' : 'unpaid')]);
        if ($data['status'] === 'verified') {
            $booking->user->notify(new BookingNotification($booking, 'A manual payment record for '.$booking->booking_number.' has been verified.'));
        }

        return back()->with('success', 'Manual payment record saved. No payment was processed by DriveEase.');
    }

    public function updatePayment(Request $request, Payment $payment): RedirectResponse
    {
        abort_unless($payment->status === 'pending', 409, 'Only pending manual payment records can be verified.');
        $data = $request->validate(['status' => ['required', 'in:verified,rejected']]);
        $payment->update([
            'status' => $data['status'],
            'paid_at' => $data['status'] === 'verified' ? now() : null,
        ]);

        $booking = $payment->booking;
        $verifiedTotal = (float) $booking->payments()->where('status', 'verified')->sum('amount');
        $expectedTotal = (float) $booking->total_price + (float) $booking->deposit;
        $booking->update(['payment_status' => $verifiedTotal >= $expectedTotal ? 'paid' : ($verifiedTotal > 0 ? 'partial' : 'unpaid')]);
        if ($data['status'] === 'verified') {
            $booking->user->notify(new BookingNotification($booking, 'A manual payment record for '.$booking->booking_number.' has been verified.'));
        }

        return back()->with('success', 'Manual payment status updated.');
    }

    public function customers(): View
    {
        return view('admin.customers', ['customers' => User::where('role', 'customer')->withCount('bookings')->latest()->paginate(15)]);
    }

    public function drivers(): View
    {
        return view('admin.drivers', ['drivers' => Driver::with('user')->withCount('bookings')->latest()->paginate(15)]);
    }

    public function updateDriver(Request $request, Driver $driver): RedirectResponse
    {
        $data = $request->validate(['is_available' => ['required', 'boolean'], 'daily_fee' => ['required', 'numeric', 'min:0']]);
        $driver->update($data);

        return back()->with('success', 'Driver availability and fee updated.');
    }

    public function reviews(): View
    {
        return view('admin.reviews', ['reviews' => Review::with(['user', 'vehicle'])->latest()->paginate(15)]);
    }

    public function updateReview(Request $request, Review $review): RedirectResponse
    {
        $data = $request->validate(['is_approved' => ['required', 'boolean']]);
        $review->update($data);

        return back()->with('success', 'Review moderation saved.');
    }

    public function reports(): View
    {
        $stats = [
            'completed' => Booking::where('status', 'completed')->count(),
            'confirmed' => Booking::where('status', 'confirmed')->count(),
            'gross_recorded' => Payment::where('status', 'verified')->sum('amount'),
            'fleet_utilization' => Vehicle::count() > 0
                ? round(Booking::whereIn('status', ['confirmed', 'completed'])->count() / Vehicle::count(), 2)
                : 0,
        ];

        return view('admin.reports', compact('stats'));
    }

    public function settings(): View
    {
        return view('admin.settings', ['settings' => Setting::query()->pluck('value', 'key')]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:120'],
            'currency' => ['required', 'in:NPR'],
            'cancellation_hours' => ['required', 'integer', 'min:0', 'max:720'],
            'rental_terms' => ['required', 'string', 'max:3000'],
        ]);
        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return back()->with('success', 'Rental settings saved.');
    }

    private function validatedVehicle(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'make' => ['nullable', 'string', 'max:80'],
            'model' => ['nullable', 'string', 'max:80'],
            'year' => ['nullable', 'integer', 'between:1980,2100'],
            'description' => ['required', 'string', 'max:5000'],
            'daily_rate' => ['required', 'numeric', 'min:0', 'max:9999999'],
            'deposit' => ['required', 'numeric', 'min:0', 'max:9999999'],
            'included_km_per_day' => ['required', 'integer', 'min:0', 'max:9999'],
            'extra_km_rate' => ['required', 'numeric', 'min:0'],
            'seats' => ['required', 'integer', 'between:1,99'],
            'transmission' => ['required', 'in:Automatic,Manual'],
            'fuel' => ['required', 'in:Petrol,Diesel,Electric,Hybrid'],
            'self_drive' => ['nullable', 'boolean'],
            'chauffeur_available' => ['nullable', 'boolean'],
            'chauffeur_daily_fee' => ['required', 'numeric', 'min:0'],
            'owner_name' => ['required', 'string', 'max:120'],
            'image_url' => ['nullable', 'url', 'max:1000'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'status' => ['required', 'in:available,unavailable,maintenance'],
            'is_featured' => ['nullable', 'boolean'],
        ]) + [
            'self_drive' => $request->boolean('self_drive'),
            'chauffeur_available' => $request->boolean('chauffeur_available'),
            'is_featured' => $request->boolean('is_featured'),
        ];
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'vehicle';
        $slug = $base;
        $number = 2;
        while (Vehicle::query()->where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$number++;
        }

        return $slug;
    }

    private function uniqueCategorySlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'category';
        $slug = $base;
        $number = 2;
        while (Category::query()->where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$number++;
        }

        return $slug;
    }
}
