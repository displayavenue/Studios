@extends('layouts.admin')
@section('title', 'Consultation requests')
@section('content')
<div class="admin-top">
    <h2>Consultation requests</h2>
    <a class="btn btn-primary" href="{{ route('admin.consultation-payments.index') }}">Payment ledger</a>
</div>

<form method="get" class="admin-actions" style="margin-bottom:1rem;display:flex;flex-wrap:wrap;gap:0.75rem;align-items:center;">
    <input type="search" name="q" value="{{ $q }}" placeholder="Name, phone, or ref" style="min-width:12rem;padding:0.55rem 0.75rem;border:1px solid #E3E8E1;border-radius:0.5rem;">
    <select name="status" style="padding:0.55rem 0.75rem;border:1px solid #E3E8E1;border-radius:0.5rem;">
        <option value="">All statuses</option>
        @foreach (['pending','contacted','scheduled','completed','cancelled'] as $s)
            <option value="{{ $s }}" @selected($status===$s)>{{ $s }}</option>
        @endforeach
    </select>
    <select name="payment_status" style="padding:0.55rem 0.75rem;border:1px solid #E3E8E1;border-radius:0.5rem;">
        <option value="">All payments</option>
        @foreach (['paid','pending','unpaid','failed'] as $s)
            <option value="{{ $s }}" @selected($paymentStatus===$s)>{{ $s }}</option>
        @endforeach
    </select>
    <button class="btn btn-secondary" type="submit">Filter</button>
</form>

<div class="admin-card"><table class="admin-table">
<thead>
<tr>
    <th>Number</th>
    <th>Patient</th>
    <th>Phone</th>
    <th>Amount</th>
    <th>Paid at</th>
    <th>Payment</th>
    <th>Status</th>
    <th></th>
</tr>
</thead>
<tbody>
@forelse($requests as $req)
<tr>
    <td>{{ $req->number }}</td>
    <td>{{ $req->patient_name }}</td>
    <td>{{ $req->patient_phone }}</td>
    <td>{{ $req->formattedPaidAmount() }}</td>
    <td>
        @if($req->paid_at)
            {{ $req->paid_at->timezone('Asia/Kolkata')->format('d M Y, g:i A') }}
        @else
            —
        @endif
    </td>
    <td><span class="badge">{{ $req->payment_status }}</span></td>
    <td><span class="badge">{{ $req->status }}</span></td>
    <td><a href="{{ route('admin.consultations.show', $req) }}">Open</a></td>
</tr>
@empty
<tr><td colspan="8">No requests yet.</td></tr>
@endforelse
</tbody></table></div>
{{ $requests->links() }}
@endsection
