@extends('layouts.admin')
@section('title', 'Reports')
@section('content')
<div class="admin-page-heading"><div><h1>Reports</h1><p>Operational summaries based on recorded bookings and manual payment verification.</p></div></div>
<div class="report-grid"><article class="report-card"><i class="bi bi-check2-circle"></i><span>Completed bookings</span><strong>{{ $stats['completed'] }}</strong><p>Bookings marked complete by staff.</p></article><article class="report-card"><i class="bi bi-calendar-check"></i><span>Confirmed bookings</span><strong>{{ $stats['confirmed'] }}</strong><p>Current bookings with confirmed status.</p></article><article class="report-card"><i class="bi bi-cash-coin"></i><span>Verified manual payments</span><strong>NPR {{ number_format($stats['gross_recorded']) }}</strong><p>Offline payment records marked verified by staff.</p></article><article class="report-card"><i class="bi bi-car-front"></i><span>Confirmed booking days / fleet vehicle</span><strong>{{ number_format($stats['fleet_utilization'], 1) }}</strong><p>A simple booking-to-fleet ratio, not a calendar-based utilization percentage.</p></article></div>
<div class="notice-strip mt-4"><i class="bi bi-info-circle"></i><span>These figures describe the data currently entered into this demo. They are not audited financial reports or real-time payment totals.</span></div>
@endsection
