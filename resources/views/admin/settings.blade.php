@extends('layouts.admin')
@section('title', 'Rental settings')
@section('content')
<div class="admin-page-heading"><div><h1>Settings</h1><p>Keep terms and public-facing rental details consistent.</p></div></div>
<form class="admin-panel admin-settings-form" method="POST" action="{{ route('admin.settings.update') }}">@csrf @method('PUT')
    <div class="mb-3"><label class="form-label" for="company_name">Company name</label><input class="form-control" id="company_name" name="company_name" required value="{{ old('company_name', $settings['company_name'] ?? 'DriveEase') }}"></div>
    <div class="mb-3"><label class="form-label" for="currency">Display currency</label><select class="form-select" id="currency" name="currency"><option value="NPR" selected>NPR — Nepalese rupee</option></select><div class="form-text">The first release is configured for NPR pricing.</div></div>
    <div class="mb-3"><label class="form-label" for="cancellation_hours">Cancellation window (hours)</label><input class="form-control" type="number" min="0" max="720" id="cancellation_hours" name="cancellation_hours" required value="{{ old('cancellation_hours', $settings['cancellation_hours'] ?? config('rental.cancellation_hours', 24)) }}"></div>
    <div class="mb-4"><label class="form-label" for="rental_terms">Rental terms shown to customers</label><textarea class="form-control" rows="6" id="rental_terms" name="rental_terms" required>{{ old('rental_terms', $settings['rental_terms'] ?? 'Booking requests are subject to staff confirmation. The refundable deposit is collected separately. Payment is recorded manually; no online payment is processed.') }}</textarea></div>
    <button class="btn btn-primary" type="submit">Save rental settings</button>
</form>
@endsection
