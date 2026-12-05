@extends('layouts.admin')
@section('title', 'Customers')
@section('content')
<div class="admin-page-heading"><div><h1>Customers</h1><p>Customer contact and reservation history.</p></div></div>
<div class="admin-panel"><div class="table-responsive"><table class="table admin-table"><thead><tr><th>Customer</th><th>Contact</th><th>Bookings</th><th>Joined</th></tr></thead><tbody>@forelse($customers as $customer)<tr><td><strong>{{ $customer->name }}</strong></td><td>{{ $customer->email }}<small class="d-block text-secondary">{{ $customer->phone ?: 'No phone added' }}</small></td><td>{{ $customer->bookings_count }}</td><td>{{ $customer->created_at->format('M j, Y') }}</td></tr>@empty<tr><td colspan="4" class="empty-table">No customer accounts yet.</td></tr>@endforelse</tbody></table></div><div class="admin-pagination">{{ $customers->links() }}</div></div>
@endsection
