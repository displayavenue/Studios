@extends('layouts.app')

@section('title', 'Customer Reviews — '.$settings->brandName())
@section('meta_description', 'Patient experiences and customer reviews for '.$settings->brandName().'. Individual stories — not evidence of treatment effectiveness.')

@section('content')
<section class="hp-reviews" id="reviews-top">
    <div class="hp-container hp-reviews__hero">
        <p class="hp-reviews__eyebrow">Your voice matters</p>
        <h1 class="hp-reviews__title">Experiences that inspire trust.</h1>
        <p class="hp-reviews__lead">Every experience helps us understand how we can serve you better. Share yours with us.</p>
        <a class="hp-btn hp-btn--primary hp-reviews__cta" href="#write-review">Write a Review →</a>
    </div>

    <div class="hp-container">
        @if (session('status') || request('submitted'))
            <p class="hp-reviews__flash" role="status">{{ session('status') ?: 'Thank you. Your review was submitted and will appear after our team verifies it.' }}</p>
        @endif

        <h2 class="hp-reviews__section-title">Experiences from our customers</h2>
        <div class="hp-reviews__stats">
            <div class="hp-reviews__stat">
                <strong>{{ $stats['total'] ?: '—' }}</strong>
                <span>Total reviews</span>
            </div>
            <div class="hp-reviews__stat">
                <strong>{{ $stats['average'] }}</strong>
                <span>Average rating</span>
            </div>
            <div class="hp-reviews__stat">
                <strong>{{ $stats['verified'] ?: '—' }}</strong>
                <span>Verified reviews</span>
            </div>
        </div>

        <div class="hp-reviews__toolbar">
            <h3 class="hp-reviews__list-title">Customer reviews</h3>
            <form method="get" action="{{ route('reviews.index') }}" class="hp-reviews__sort">
                @if ($filter !== 'all')
                    <input type="hidden" name="filter" value="{{ $filter }}">
                @endif
                <label class="hp-sr-only" for="reviews-sort">Sort</label>
                <select id="reviews-sort" name="sort" class="hp-reviews__sort-select" onchange="this.form.submit()">
                    <option value="recent" @selected($sort === 'recent')>Sort: Most recent</option>
                    <option value="rating" @selected($sort === 'rating')>Sort: Highest rated</option>
                </select>
            </form>
        </div>

        <div class="hp-reviews__chips" aria-label="Review filters">
            <a class="hp-reviews__chip {{ $filter === 'all' ? 'is-active' : '' }}" href="{{ route('reviews.index', array_filter(['sort' => $sort !== 'recent' ? $sort : null])) }}">All reviews</a>
            <a class="hp-reviews__chip {{ $filter === 'products' ? 'is-active' : '' }}" href="{{ route('reviews.index', array_filter(['filter' => 'products', 'sort' => $sort !== 'recent' ? $sort : null])) }}">Products</a>
            <a class="hp-reviews__chip {{ $filter === 'consultations' ? 'is-active' : '' }}" href="{{ route('reviews.index', array_filter(['filter' => 'consultations', 'sort' => $sort !== 'recent' ? $sort : null])) }}">Consultations</a>
            <a class="hp-reviews__chip {{ $filter === 'service' ? 'is-active' : '' }}" href="{{ route('reviews.index', array_filter(['filter' => 'service', 'sort' => $sort !== 'recent' ? $sort : null])) }}">Service</a>
        </div>

        <p class="hp-reviews__disclaimer">These are individual patient experiences and are not evidence of treatment effectiveness. For doctor-specific feedback, open a doctor profile and use Write a consultation review.</p>

        @if ($reviews->isEmpty())
            <div class="hp-empty">Published reviews will appear here after verification.</div>
        @else
            <div class="hp-reviews__list">
                @foreach ($reviews as $review)
                    <article class="hp-review-card">
                        <div class="hp-review-card__top">
                            <div class="hp-review-card__who">
                                <span class="hp-review-card__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($review->displayName(), 0, 1)) }}</span>
                                <div>
                                    <strong>{{ $review->displayName() }}</strong>
                                    <p class="hp-muted">{{ $review->is_verified ? 'Verified customer' : 'Customer' }}</p>
                                </div>
                            </div>
                            @if ($review->is_verified)
                                <span class="hp-review-card__badge">Verified</span>
                            @endif
                        </div>
                        <div class="hp-review-card__stars" aria-label="{{ $review->rating }} out of 5 stars">
                            @for ($i = 1; $i <= 5; $i++)
                                <span class="{{ $i <= $review->rating ? 'is-on' : '' }}" aria-hidden="true">★</span>
                            @endfor
                        </div>
                        <p class="hp-review-card__body">{{ $review->body }}</p>
                        @if ($review->photo)
                            <img class="hp-review-card__photo" src="{{ $review->photo->publicUrl() }}" alt="Review photo from {{ $review->displayName() }}" loading="lazy">
                        @endif
                        <div class="hp-review-card__meta">
                            {{ $review->categoryLabel() }}
                            @if ($review->doctor)
                                · {{ $review->doctor->full_name }}
                            @endif
                            @if ($review->published_at)
                                · {{ $review->published_at->timezone('Asia/Kolkata')->format('d M Y') }}
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="hp-reviews__pager">{{ $reviews->links() }}</div>
        @endif
    </div>

    <section class="hp-reviews__form-wrap" id="write-review" aria-labelledby="write-review-heading">
        <div class="hp-container">
            <div class="hp-reviews__form-head">
                <a class="hp-reviews__view-all" href="#reviews-top">View all reviews →</a>
                <h2 id="write-review-heading">We'd love to hear from you.</h2>
                <p>Had an experience with {{ $settings->brandName() }}? Share your feedback with us.</p>
            </div>

            @include('partials.review-form-general')

            <p class="hp-reviews__brand">{{ strtoupper($settings->brandName()) }}</p>
            <p class="hp-reviews__tagline">Quality · Care · Consistency</p>
        </div>
    </section>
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
