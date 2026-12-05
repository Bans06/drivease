@extends('layouts.app')
@section('title', 'Driver desk')
@section('content')
<section class="page-hero compact-hero"><div class="container"><h1>Your upcoming assignments.</h1><p>Bookings assigned to your driver profile appear here.</p></div></section>
<section class="section-shell"><div class="container narrow-container">
    <div class="driver-status-line"><span class="status-pill {{ $driver->is_available ? 'status-confirmed' : 'status-cancelled' }}">{{ $driver->is_available ? 'Available' : 'Unavailable' }}</span><span>Current profile rate: NPR {{ number_format($driver->daily_fee) }} per day</span></div>
    @forelse($bookings as $booking)<article class="driver-booking"><div class="driver-booking-time"><i class="bi bi-calendar-event"></i><span>{{ $booking->starts_at->format('D, M j · g:i A') }}</span></div><h2>{{ $booking->vehicle->name }}</h2><p>{{ $booking->user->name }} · {{ $booking->passengers }} passenger(s)</p><div class="trip-stops compact-stops"><div><span class="stop-dot pickup-dot"></span><section><small>Pick-up</small><strong>{{ $booking->pickup_location }}</strong></section></div><div><span class="stop-dot return-dot"></span><section><small>Drop-off</small><strong>{{ $booking->dropoff_location }}</strong></section></div></div><a class="btn btn-outline-primary btn-sm" href="{{ route('bookings.show', $booking) }}">Open booking</a></article>@empty<div class="empty-state"><i class="bi bi-calendar2-check"></i><h2>No upcoming assignments.</h2><p>New assigned bookings will show up here.</p></div>@endforelse
    {{ $bookings->links() }}
</div></section>
@endsection
