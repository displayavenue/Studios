@extends('layouts.app')
@php($settings = app(\App\Services\SiteSettings::class))
@section('title', $consultation->number.' — '.$settings->brandName())
@section('content')
<section class="hp-page"><div class="hp-container" style="max-width:36rem;">
<h1>{{ $consultation->number }}</h1>

<p><strong>Patient:</strong> {{ $consultation->patient_name }}</p>
<p><strong>Phone:</strong> {{ $consultation->patient_phone }}</p>
@if($consultation->patient_email)
<p><strong>Email:</strong> {{ $consultation->patient_email }}</p>
@endif
@if($consultation->doctor)
<p><strong>Doctor:</strong> {{ $consultation->doctor->full_name }}</p>
@endif
@if($consultation->preferred_window)
<p><strong>Preferred slot:</strong> {{ $consultation->preferred_window }}</p>
@endif
@if($consultation->concern)
<p><strong>Concern:</strong> {{ $consultation->concern }}</p>
@endif
<p><strong>Amount:</strong> {{ $consultation->formattedPaidAmount() }}</p>
<p><strong>Payment:</strong> {{ $consultation->payment_status }}
@if($consultation->paid_at)
 — paid on {{ $consultation->paid_at->timezone('Asia/Kolkata')->format('d M Y, g:i A') }} IST
@endif
</p>
<p><strong>Booking status:</strong> {{ $consultation->status }}</p>
@if($consultation->meeting_url && $consultation->isPaid())
<p><strong>Meeting link:</strong> <a href="{{ $consultation->meeting_url }}" target="_blank" rel="noopener">{{ $consultation->meeting_url }}</a></p>
@endif

@if(! $consultation->isPaid())
<p>
    @if(! $consultation->preferred_window)
        <a class="hp-btn hp-btn--secondary" href="{{ route('consultations.schedule', $consultation) }}">Choose slot</a>
    @endif
    <a class="hp-btn hp-btn--primary" href="{{ route('consultations.pay', $consultation) }}">Pay consultation fee</a>
</p>
@endif

<p style="margin-top:1.5rem;"><a href="{{ route('account.consultations') }}">All consultations</a> · <a href="{{ route('account.dashboard') }}">Account</a></p>
</div></section>
@endsection
