@extends('layouts.app')

@php($pageTitle = $page->title ?? 'Contact')

@section('title', $page->seo_title ?? ($pageTitle.' — '.$settings->brandName()))
@section('meta_description', $page->seo_description ?? ('Reach '.$settings->brandName()))

@section('content')
<section class="hp-page">
    <div class="hp-container">
        <h1>{{ $pageTitle }}</h1>
        @if (!empty($page?->body))
            <div class="hp-prose">{!! $page->body !!}</div>
        @else
            <p class="hp-section__lead">Reach {{ $settings->brandName() }} using the details below.</p>
        @endif

        <p><strong>Phone:</strong> <a href="tel:{{ $settings->phoneTel() }}">{{ $settings->phoneDisplay() }}</a></p>
        <p><strong>Location:</strong> {{ $settings->locationLabel() }}</p>
        <p><strong>Head Office:</strong> {{ $settings->headOfficeAddress() }}</p>

        @if (session('status'))
            <div class="hp-status" role="status">{{ session('status') }}</div>
        @endif

        <form class="hp-form" method="post" action="{{ route('contact.store') }}" style="margin-top:1.5rem;">
            @csrf
            <input type="hidden" name="lead_form" value="contact">
            <label class="hp-label">
                Name
                <input class="hp-input" type="text" name="name" value="{{ old('name') }}" required maxlength="120">
                @error('name')<p class="hp-error">{{ $message }}</p>@enderror
            </label>
            <label class="hp-label">
                Phone or email
                <input class="hp-input" type="text" name="contact" value="{{ old('contact') }}" required maxlength="190">
                @error('contact')<p class="hp-error">{{ $message }}</p>@enderror
            </label>
            <label class="hp-label">
                Message
                <textarea class="hp-textarea" name="message" required maxlength="5000">{{ old('message') }}</textarea>
                @error('message')<p class="hp-error">{{ $message }}</p>@enderror
            </label>
            <label class="hp-check">
                <input type="checkbox" name="consent" value="1" @checked(old('consent'))>
                <span>I agree to be contacted about this enquiry. Please do not include sensitive medical details.</span>
            </label>
            @error('consent')<p class="hp-error">{{ $message }}</p>@enderror
            <button class="hp-btn hp-btn--primary" type="submit">Send message</button>
        </form>
    </div>
</section>
@endsection
