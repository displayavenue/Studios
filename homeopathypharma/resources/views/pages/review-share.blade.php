@extends('layouts.review-standalone')

@section('title', 'Share your review — '.$settings->brandName())
@section('meta_description', 'Share your experience with '.$settings->brandName().'.')

@section('content')
<section class="hp-reviews hp-reviews--standalone">
    <div class="hp-review-standalone__brand">
        <img src="{{ asset('images/brand/logo-hp.png') }}?v=20261105-logo-crisp" alt="{{ $settings->brandName() }}" width="160" height="78">
        <strong>{{ $settings->brandName() }}</strong>
    </div>

    @if (session('status') || request('submitted'))
        <div class="hp-container">
            <p class="hp-reviews__flash" role="status">{{ session('status') ?: 'Thank you. Your review was submitted and will appear after our team verifies it.' }}</p>
            <p class="hp-reviews__standalone-done">You can close this page now. Thank you for sharing your experience.</p>
        </div>
    @else
        <section class="hp-reviews__form-wrap hp-reviews__form-wrap--solo" aria-labelledby="write-review-heading">
            <div class="hp-container">
                <div class="hp-reviews__form-head">
                    <h2 id="write-review-heading">We'd love to hear from you.</h2>
                    <p>Had an experience with {{ $settings->brandName() }}? Share your feedback with us.</p>
                </div>

                @if ($doctor)
                    @include('partials.review-form-doctor', [
                        'doctor' => $doctor,
                        'formAction' => route('reviews.share.store'),
                        'redirectField' => 'share',
                    ])
                @else
                    @include('partials.review-form-general', [
                        'formAction' => route('reviews.share.store'),
                        'redirectField' => 'share',
                    ])
                @endif

                <p class="hp-reviews__brand">{{ strtoupper($settings->brandName()) }}</p>
                <p class="hp-reviews__tagline">Quality · Care · Consistency</p>
            </div>
        </section>
    @endif
</section>

@push('scripts')
<script>
(function () {
  document.querySelectorAll('[data-star-rating]').forEach(function (group) {
    var inputs = group.querySelectorAll('input[type="radio"]');
    function paint() {
      var val = 0;
      inputs.forEach(function (input) { if (input.checked) val = parseInt(input.value, 10); });
      inputs.forEach(function (input) {
        var star = input.parentElement.querySelector('span[aria-hidden]');
        if (star) star.classList.toggle('is-on', parseInt(input.value, 10) <= val);
      });
    }
    inputs.forEach(function (input) { input.addEventListener('change', paint); });
    paint();
  });
})();
</script>
@endpush
@endsection
