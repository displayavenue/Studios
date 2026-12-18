@extends('layouts.admin')
@section('title', 'Consultation payments')
@section('content')
<div class="admin-top">
    <h2>Consultation payments</h2>
    <a class="btn btn-secondary" href="{{ route('admin.consultations.index') }}">All consult requests</a>
</div>

<form method="get" class="admin-actions" style="margin-bottom:1rem;display:flex;flex-wrap:wrap;gap:0.75rem;align-items:center;">
    <input type="search" name="q" value="{{ $q }}" placeholder="Name, phone, email, or ref" style="min-width:14rem;padding:0.55rem 0.75rem;border:1px solid #E3E8E1;border-radius:0.5rem;">
    <select name="payment_status" style="padding:0.55rem 0.75rem;border:1px solid #E3E8E1;border-radius:0.5rem;">
        <option value="">All payment statuses</option>
        @foreach (['paid','pending','unpaid','failed'] as $s)
            <option value="{{ $s }}" @selected($paymentStatus===$s)>{{ $s }}</option>
        @endforeach
    </select>
    <button class="btn btn-secondary" type="submit">Filter</button>
</form>

<div class="admin-card">
<table class="admin-table">
<thead>
<tr>
    <th>Paid at</th>
    <th>Name</th>
    <th>Phone</th>
    <th>Amount</th>
    <th>Reference</th>
    <th>Doctor</th>
    <th>Status</th>
    <th></th>
</tr>
</thead>
<tbody>
@forelse($payments as $row)
<tr>
    <td>
        @if($row->paid_at)
            {{ $row->paid_at->timezone('Asia/Kolkata')->format('d M Y, g:i A') }} IST
        @else
            —
        @endif
    </td>
    <td>{{ $row->patient_name }}</td>
    <td>{{ $row->patient_phone }}</td>
    <td>{{ $row->formattedPaidAmount() }}</td>
    <td>{{ $row->number }}</td>
    <td>{{ $row->doctor?->full_name ?: '—' }}</td>
    <td><span class="badge">{{ $row->payment_status }}</span></td>
    <td><a href="{{ route('admin.consultations.show', $row) }}">Open</a></td>
</tr>
@empty
<tr><td colspan="8">No consultation payments found.</td></tr>
@endforelse
</tbody>
</table>
</div>
{{ $payments->links() }}
@endsection
