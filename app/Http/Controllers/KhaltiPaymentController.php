<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Notifications\BookingNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class KhaltiPaymentController extends Controller
{
    public function initiate(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($request->user()->role === 'customer' && $request->user()->id === $booking->user_id, 403);
        abort_unless(in_array($booking->status, ['pending', 'confirmed'], true), 409);

        $booking->loadMissing(['user']);
        $expected = (float) $booking->total_price + (float) $booking->deposit;
        $paid = (float) $booking->payments()->where('status', 'verified')->sum('amount');
        $due = round($expected - $paid, 2);

        if ($due <= 0) {
            return back()->with('success', 'This booking is already fully paid.');
        }
        if ($due < 10) {
            return back()->withErrors(['payment' => 'Khalti checkout requires a minimum payment of NPR 10. Please contact DriveEase to settle the remaining balance.']);
        }

        $secret = config('services.khalti.secret_key');
        $base = rtrim((string) config('services.khalti.base_url'), '/');
        if (! $secret || ! $base) {
            return back()->withErrors(['payment' => 'Khalti is not configured. Add your sandbox secret key to .env first.']);
        }

        $existing = $booking->payments()
            ->where('method', 'khalti')
            ->where('status', 'pending')
            ->whereNotNull('pidx')
            ->whereNotNull('gateway_payment_url')
            ->where('created_at', '>=', now()->subMinutes(55))
            ->latest()
            ->first();

        if ($existing) {
            return redirect()->away($existing->gateway_payment_url);
        }

        $payment = $booking->payments()->create([
            'amount' => $due,
            'method' => 'khalti',
            'status' => 'pending',
            'notes' => 'Khalti checkout initiated.',
        ]);

        $payload = [
            'return_url' => route('payments.khalti.callback'),
            'website_url' => config('app.url'),
            'amount' => (int) round($due * 100),
            'purchase_order_id' => $booking->booking_number.'-'.$payment->id,
            'purchase_order_name' => 'DriveEase booking '.$booking->booking_number,
            'customer_info' => [
                'name' => $booking->user->name,
                'email' => $booking->user->email,
            ],
        ];

        try {
            $response = Http::acceptJson()
                ->withHeaders(['Authorization' => 'Key '.$secret])
                ->timeout(20)
                ->post($base.'/epayment/initiate/', $payload);

            if (! $response->successful() || ! $response->json('pidx') || ! $response->json('payment_url')) {
                $payment->update(['status' => 'rejected', 'gateway_status' => 'initiation_failed']);
                report(new \RuntimeException('Khalti initiate failed: '.$response->body()));
                return back()->withErrors(['payment' => 'Khalti could not initiate payment. Please try again.']);
            }

            $payment->update([
                'pidx' => $response->json('pidx'),
                'gateway_payment_url' => $response->json('payment_url'),
                'gateway_status' => 'Initiated',
            ]);

            return redirect()->away($response->json('payment_url'));
        } catch (\Throwable $exception) {
            report($exception);
            $payment->update(['status' => 'rejected', 'gateway_status' => 'initiation_error']);
            return back()->withErrors(['payment' => 'Could not connect to Khalti. Please try again.']);
        }
    }

    public function callback(Request $request): RedirectResponse
    {
        $pidx = $request->query('pidx');
        abort_unless(is_string($pidx) && $pidx !== '', 400);

        $payment = Payment::query()->where('method', 'khalti')->where('pidx', $pidx)->firstOrFail();
        $booking = $payment->booking;
        abort_unless($request->user() && $request->user()->id === $booking->user_id, 403);

        $secret = config('services.khalti.secret_key');
        $base = rtrim((string) config('services.khalti.base_url'), '/');
        if (! $secret || ! $base) {
            return redirect()->route('bookings.show', $booking)->with('payment_status', 'Khalti verification is not configured. No payment status was changed.');
        }

        try {
            $response = Http::acceptJson()
                ->withHeaders(['Authorization' => 'Key '.$secret])
                ->timeout(20)
                ->post($base.'/epayment/lookup/', ['pidx' => $pidx]);

            if (! $response->successful()) {
                report(new \RuntimeException('Khalti lookup failed: '.$response->body()));
                return redirect()->route('bookings.show', $booking)->with('payment_status', 'Khalti could not verify this payment yet. Your booking remains unpaid until verification succeeds.');
            }

            $result = $response->json();
            $status = (string) ($result['status'] ?? 'Unknown');
            $expectedPaisa = (int) round((float) $payment->amount * 100);

            if (($result['pidx'] ?? null) !== $pidx || (int) ($result['total_amount'] ?? -1) !== $expectedPaisa) {
                $payment->update(['gateway_status' => 'verification_mismatch']);
                return redirect()->route('bookings.show', $booking)->with('payment_status', 'The Khalti payment details did not match this booking. Please contact DriveEase.');
            }

            $wasAlreadyVerified = $payment->status === 'verified';

            DB::transaction(function () use ($payment, $result, $status): void {
                $lockedPayment = Payment::query()->lockForUpdate()->findOrFail($payment->id);

                if ($lockedPayment->status !== 'verified') {
                    $changes = [
                        'gateway_status' => $status,
                        'reference' => $result['transaction_id'] ?? $lockedPayment->reference,
                    ];
                    if ($status === 'Completed' && ! (bool) ($result['refunded'] ?? false)) {
                        $changes['status'] = 'verified';
                        $changes['paid_at'] = now();
                    } elseif (in_array($status, ['Expired', 'User canceled', 'Failed', 'Refunded'], true)) {
                        $changes['status'] = 'rejected';
                    }
                    $lockedPayment->update($changes);
                }

                $lockedBooking = Booking::query()->lockForUpdate()->findOrFail($lockedPayment->booking_id);
                $verified = (float) $lockedBooking->payments()->where('status', 'verified')->sum('amount');
                $total = (float) $lockedBooking->total_price + (float) $lockedBooking->deposit;
                $lockedBooking->update([
                    'payment_status' => $verified >= $total ? 'paid' : ($verified > 0 ? 'partial' : 'unpaid'),
                ]);
            });

            $payment->refresh();
            if ($payment->status === 'verified') {
                if (! $wasAlreadyVerified) {
                    $booking->user->notify(new BookingNotification($booking, 'Khalti payment for '.$booking->booking_number.' has been verified.'));
                }
                return redirect()->route('bookings.show', $booking)->with('payment_status', 'Khalti payment verified successfully.');
            }

            return redirect()->route('bookings.show', $booking)->with('payment_status', 'Khalti payment status: '.$status.'. Your booking has not been marked as paid.');
        } catch (\Throwable $exception) {
            report($exception);
            return redirect()->route('bookings.show', $booking)->with('payment_status', 'Payment verification could not be completed. Refresh your booking later; it remains unpaid until verified.');
        }
    }
}
