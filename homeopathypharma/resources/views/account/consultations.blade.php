@extends('layouts.app')
@php($settings = app(\App\Services\SiteSettings::class))
@section('title', 'My consultations — '.$settings->brandName())
@section('content')
<section class="hp-page"><div class="hp-container">
<h1>Your consultations</h1>
<p class="hp-muted">Bookings and consultation fee payments linked to your account.</p>

@forelse ($consultations as $consultation)
<article class="hp-account-row" style="padding:1rem 0;border-bottom:1px solid #E3E8E1;">
    <p style="margin:0 0 0.35rem;">
        <a href="{{ route('account.consultations.show', $consultation) }}"><strong>{{ $consultation->number }}</strong></a>
        @if($consultation->doctor)
            — {{ $consultation->doctor->full_name }}
        @endif
    </p>
    <p style="margin:0;color:#4A5548;">
        {{ $consultation->patient_name }} · {{ $consultation->patient_phone }}
        · {{ $consultation->formattedPaidAmount() }}
        @if($consultation->isPaid() && $consultation->paid_at)
            · paid {{ $consultation->paid_at->timezone('Asia/Kolkata')->format('d M Y, g:i A') }} IST
        @else
            · <span style="text-transform:capitalize;">{{ $consultation->payment_status }}</span>
        @endif
    </p>
    @if($consultation->preferred_window)
        <p style="margin:0.35rem 0 0;color:#4A5548;">Preferred slot: {{ $consultation->preferred_window }}</p>
    @endif
</article>
@empty
<div class="hp-empty">No consultations yet. <a href="{{ route('doctors.index') }}">Book a doctor</a>.</div>
@endforelse

{{ $consultations->links() }}
<p style="margin-top:1.5rem;"><a href="{{ route('account.dashboard') }}">Back to account</a></p>
</div></section>
@endsection
