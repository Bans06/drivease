@extends('layouts.app')
@section('title', 'Booking confirmation')
@section('content')
<section class="section-shell"><div class="container narrow-container"><div class="confirmation-page"><span class="confirmation-check"><i class="bi bi-check2"></i></span><h1>Thanks, {{ $booking->user->name }}.</h1><p>Your request <strong>{{ $booking->booking_number }}</strong> is pending review. We’ll confirm the vehicle and send you an update.</p><div class="confirmation-vehicle"><img src="{{ $booking->vehicle->image_url }}" alt="{{ $booking->vehicle->name }}"><div><strong>{{ $booking->vehicle->name }}</strong><span>{{ $booking->starts_at->format('M j, Y') }} – {{ $booking->ends_at->format('M j, Y') }}</span></div></div><a class="btn btn-primary" href="{{ route('bookings.show', $booking) }}">View booking details <i class="bi bi-arrow-right ms-1"></i></a></div></div></section>
@endsection
