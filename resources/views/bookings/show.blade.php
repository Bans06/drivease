@extends('layouts.app')
@section('title', 'Booking '.$booking->booking_number)
@section('content')
<section class="section-shell booking-detail-section"><div class="container">
    <nav class="breadcrumbs"><a href="{{ route('account.dashboard') }}">My account</a><i class="bi bi-chevron-right"></i><span>{{ $booking->booking_number }}</span></nav>
    <div class="booking-detail-header"><div><p class="booking-ref">{{ $booking->booking_number }}</p><h1>Your trip, taking shape.</h1><p>We’ll keep the reservation details and updates together here.</p></div><span class="status-pill status-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span></div>
    @if(session('payment_status'))<div class="alert alert-info" role="alert">{{ session('payment_status') }}</div>@endif
    <div class="booking-detail-grid"><div class="booking-detail-main">
        <article class="booking-vehicle"><img src="{{ $booking->vehicle->image_url }}" alt="{{ $booking->vehicle->name }}"><div><p>{{ $booking->vehicle->category->name }}</p><h2>{{ $booking->vehicle->name }}</h2><span>{{ $booking->vehicle->seats }} seats · {{ $booking->vehicle->transmission }} · {{ $booking->vehicle->fuel }}</span></div></article>
        <div class="trip-stops"><div><span class="stop-dot pickup-dot"></span><section><small>Pick-up</small><strong>{{ $booking->pickup_location }}</strong><time>{{ $booking->starts_at->format('D, M j · g:i A') }}</time></section></div><div><span class="stop-dot return-dot"></span><section><small>Drop-off</small><strong>{{ $booking->dropoff_location }}</strong><time>{{ $booking->ends_at->format('D, M j · g:i A') }}</time></section></div></div>
        <div class="booking-info-row"><div><span>Passengers</span><strong>{{ $booking->passengers }}</strong></div><div><span>Travel style</span><strong>{{ $booking->with_driver ? 'With chauffeur' : 'Self-drive' }}</strong></div><div><span>Payment status</span><strong>{{ ucfirst($booking->payment_status) }}</strong></div></div>
        <div class="estimate-box booking-estimate"><h2>Price breakdown</h2><div><span>{{ $booking->rental_days }} rental day(s) × NPR {{ number_format($booking->vehicle->daily_rate) }}</span><strong>NPR {{ number_format($booking->vehicle_rate) }}</strong></div>@if($booking->driver_fee > 0)<div><span>Chauffeur service</span><strong>NPR {{ number_format($booking->driver_fee) }}</strong></div>@endif<div><span>Rental estimate</span><strong>NPR {{ number_format($booking->total_price) }}</strong></div><div><span>Refundable deposit</span><strong>NPR {{ number_format($booking->deposit) }}</strong></div><div class="estimate-total"><span>Estimated total including deposit</span><strong>NPR {{ number_format($booking->total_price + $booking->deposit) }}</strong></div>
            @php
                $verifiedPayments = (float) $booking->payments->where('status', 'verified')->sum('amount');
                $amountDue = max(0, round((float) $booking->total_price + (float) $booking->deposit - $verifiedPayments, 2));
            @endphp
            @if($booking->payment_status !== 'paid' && in_array($booking->status, ['pending', 'confirmed'], true) && $amountDue >= 10)
                <div class="mt-3 p-3 border rounded">
                    <p class="mb-2"><strong>Amount due: NPR {{ number_format($amountDue, 2) }}</strong></p>
                    <p class="small text-muted">Pay securely through Khalti. Your payment status changes only after DriveEase verifies the transaction with Khalti.</p>
                    <form method="POST" action="{{ route('payments.khalti.initiate', $booking) }}">
                        @csrf
                        <button class="btn btn-primary w-100" type="submit"><i class="bi bi-wallet2 me-1"></i> Pay with Khalti</button>
                    </form>
                </div>
            @elseif($booking->payment_status === 'paid')
                <div class="alert alert-success mt-3 mb-0">This booking is fully paid.</div>
            @endif
            @if($booking->payments->isNotEmpty())
                <div class="mt-3"><h3 class="h6">Payment history</h3>
                    @foreach($booking->payments->sortByDesc('created_at') as $payment)
                        <div class="d-flex justify-content-between gap-3 border-top py-2 small">
                            <span>{{ ucfirst(str_replace('_', ' ', $payment->method)) }} · {{ ucfirst($payment->status) }}</span>
                            <strong>NPR {{ number_format((float) $payment->amount, 2) }}</strong>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
        @if(in_array($booking->status, ['pending','confirmed'], true))<form action="{{ route('bookings.cancel', $booking) }}" method="POST" class="cancel-form" data-confirm="Cancel this reservation?">@csrf<label class="form-label" for="cancel-reason">If you like, tell us why</label><input class="form-control" id="cancel-reason" name="reason" maxlength="500" placeholder="Optional reason"><button class="btn btn-outline-danger mt-2" type="submit">Cancel {{ $booking->status === 'pending' ? 'request' : 'booking' }}</button></form>@endif
    </div><aside class="confirmation-card"><div class="confirmation-qr">{!! $qrCode !!}</div><h2>Booking confirmation</h2><p>Show this code to the DriveEase team when you arrive.</p><div class="confirmation-code">{{ $booking->confirmation_code }}</div><a class="btn btn-primary w-100" href="{{ route('bookings.invoice', $booking) }}"><i class="bi bi-download me-1"></i> Download invoice</a><p class="confirmation-note">Invoice contains the current estimate and booking details. Payment receipts are recorded separately.</p></aside></div>
</div></section>
@endsection
