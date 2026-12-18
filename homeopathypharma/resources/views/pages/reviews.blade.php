@extends('layouts.app')

@section('title', 'Customer Reviews — '.$settings->brandName())
@section('meta_description', 'Patient experiences and customer reviews for '.$settings->brandName().'. Individual stories — not evidence of treatment effectiveness.')

@section('content')
<section class="hp-reviews">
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

        <p class="hp-reviews__disclaimer">These are individual patient experiences and are not evidence of treatment effectiveness.</p>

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
                <a class="hp-reviews__view-all" href="{{ route('reviews.index') }}">View all reviews →</a>
                <h2 id="write-review-heading">We'd love to hear from you.</h2>
                <p>Had an experience with {{ $settings->brandName() }}? Share your feedback with us.</p>
            </div>

            <form class="hp-reviews__form" method="post" action="{{ route('reviews.store') }}" enctype="multipart/form-data" data-review-form>
                @csrf
                <h3>Share your experience</h3>

                <label class="hp-label">Your name
                    <input class="hp-input" type="text" name="author_name" value="{{ old('author_name') }}" placeholder="Enter your name" required maxlength="120">
                </label>

                <label class="hp-label">Email
                    <input class="hp-input" type="email" name="author_email" value="{{ old('author_email') }}" placeholder="you@example.com" required maxlength="190">
                </label>

                <label class="hp-label">Order ID <span class="hp-muted">(optional, for verification)</span>
                    <input class="hp-input" type="text" name="order_id" value="{{ old('order_id') }}" placeholder="Order ID" maxlength="80">
                </label>

                <label class="hp-label">What would you like to review?
                    <select class="hp-input" name="category" required data-review-category>
                        <option value="" disabled @selected(old('category') === null)>Select an experience</option>
                        @foreach (\App\Models\CustomerReview::categoryOptions() as $value => $label)
                            <option value="{{ $value }}" @selected(old('category') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>

                <fieldset class="hp-reviews__stars-field">
                    <legend>Your rating</legend>
                    <div class="hp-reviews__star-pick" data-star-rating>
                        @for ($i = 1; $i <= 5; $i++)
                            <label>
                                <input type="radio" name="rating" value="{{ $i }}" @checked((int) old('rating', 0) === $i) required>
                                <span aria-hidden="true">★</span>
                                <span class="hp-sr-only">{{ $i }} star{{ $i > 1 ? 's' : '' }}</span>
                            </label>
                        @endfor
                    </div>
                </fieldset>

                <label class="hp-label">Your review
                    <textarea class="hp-input" name="body" rows="5" placeholder="Tell us about your experience..." required minlength="20" maxlength="4000">{{ old('body') }}</textarea>
                </label>

                <label class="hp-label">Upload a photo <span class="hp-muted">(optional)</span>
                    <input class="hp-input" type="file" name="photo" accept="image/jpeg,image/png,image/webp,image/gif">
                </label>

                <div class="hp-reviews__doctor-block" data-doctor-fields hidden>
                    <h4>Consultation experience</h4>
                    <p class="hp-muted">These questions help other patients understand your consult experience.</p>

                    <label class="hp-label">Which doctor did you consult?
                        <select class="hp-input" name="doctor_profile_id" data-doctor-required>
                            <option value="">Select a doctor</option>
                            @foreach ($doctors as $doctor)
                                <option value="{{ $doctor->id }}" @selected((string) old('doctor_profile_id') === (string) $doctor->id)>{{ $doctor->full_name }}</option>
                            @endforeach
                        </select>
                    </label>

                    <fieldset class="hp-reviews__stars-field">
                        <legend>How would you rate your consultation experience?</legend>
                        <div class="hp-reviews__star-pick" data-star-rating>
                            @for ($i = 1; $i <= 5; $i++)
                                <label>
                                    <input type="radio" name="consultation_rating" value="{{ $i }}" @checked((int) old('consultation_rating', 0) === $i)>
                                    <span aria-hidden="true">★</span>
                                    <span class="hp-sr-only">{{ $i }} star{{ $i > 1 ? 's' : '' }}</span>
                                </label>
                            @endfor
                        </div>
                    </fieldset>

                    <label class="hp-label">How satisfied were you with the doctor's way of understanding your concerns?
                        <select class="hp-input" name="understanding_satisfaction">
                            <option value="">Select</option>
                            <option value="very_satisfied" @selected(old('understanding_satisfaction') === 'very_satisfied')>Very satisfied</option>
                            <option value="satisfied" @selected(old('understanding_satisfaction') === 'satisfied')>Satisfied</option>
                            <option value="neutral" @selected(old('understanding_satisfaction') === 'neutral')>Neutral</option>
                            <option value="not_satisfied" @selected(old('understanding_satisfaction') === 'not_satisfied')>Not satisfied</option>
                        </select>
                    </label>

                    <label class="hp-label">Was the doctor able to explain your concerns and treatment approach clearly?
                        <select class="hp-input" name="explanation_clarity">
                            <option value="">Select</option>
                            <option value="completely" @selected(old('explanation_clarity') === 'completely')>Yes, completely</option>
                            <option value="some_extent" @selected(old('explanation_clarity') === 'some_extent')>To some extent</option>
                            <option value="no" @selected(old('explanation_clarity') === 'no')>No</option>
                        </select>
                    </label>

                    <label class="hp-label">How would you describe the doctor's behaviour and communication?
                        <select class="hp-input" name="behaviour_communication">
                            <option value="">Select</option>
                            <option value="very_friendly" @selected(old('behaviour_communication') === 'very_friendly')>Very friendly and approachable</option>
                            <option value="professional" @selected(old('behaviour_communication') === 'professional')>Professional and supportive</option>
                            <option value="good" @selected(old('behaviour_communication') === 'good')>Good</option>
                            <option value="needs_improvement" @selected(old('behaviour_communication') === 'needs_improvement')>Needs improvement</option>
                        </select>
                    </label>

                    <label class="hp-label">Would you consider consulting this doctor again?
                        <select class="hp-input" name="consult_again">
                            <option value="">Select</option>
                            <option value="definitely" @selected(old('consult_again') === 'definitely')>Definitely</option>
                            <option value="maybe" @selected(old('consult_again') === 'maybe')>Maybe</option>
                            <option value="no" @selected(old('consult_again') === 'no')>No</option>
                        </select>
                    </label>

                    <label class="hp-label">Share your experience with the doctor
                        <textarea class="hp-input" name="doctor_experience" rows="4" placeholder="Share your experience with the doctor..." maxlength="4000">{{ old('doctor_experience') }}</textarea>
                    </label>

                    <label class="hp-label">Would you recommend this doctor to others?
                        <select class="hp-input" name="recommend_doctor">
                            <option value="">Select</option>
                            <option value="yes" @selected(old('recommend_doctor') === 'yes')>Yes</option>
                            <option value="maybe" @selected(old('recommend_doctor') === 'maybe')>Maybe</option>
                            <option value="no" @selected(old('recommend_doctor') === 'no')>No</option>
                        </select>
                    </label>
                </div>

                <fieldset class="hp-reviews__display">
                    <legend>Can we display your review on our website?</legend>
                    <label class="hp-reviews__radio"><input type="radio" name="display_preference" value="named" @checked(old('display_preference', 'named') === 'named') required> Yes, with my name.</label>
                    <label class="hp-reviews__radio"><input type="radio" name="display_preference" value="anonymous" @checked(old('display_preference') === 'anonymous')> Yes, but anonymously.</label>
                </fieldset>

                @if ($errors->any())
                    <p class="hp-reviews__error" role="alert">{{ $errors->first() }}</p>
                @endif

                <button class="hp-btn hp-btn--primary hp-reviews__submit" type="submit">Submit Review</button>
                <p class="hp-reviews__note">Reviews are subject to verification before publication.</p>
            </form>

            <p class="hp-reviews__brand">{{ strtoupper($settings->brandName()) }}</p>
            <p class="hp-reviews__tagline">Quality · Care · Consistency</p>
        </div>
    </section>
</section>

@push('scripts')
<script>
(function () {
  var form = document.querySelector('[data-review-form]');
  if (!form) return;
  var category = form.querySelector('[data-review-category]');
  var block = form.querySelector('[data-doctor-fields]');
  function sync() {
    var isConsult = category && category.value === 'consultation';
    if (block) block.hidden = !isConsult;
    form.querySelectorAll('[data-doctor-fields] select, [data-doctor-fields] textarea, [data-doctor-fields] input').forEach(function (el) {
      if (el.name === 'consultation_rating' || el.type === 'radio') {
        el.required = isConsult && el.type === 'radio' ? false : isConsult;
        return;
      }
      if (el.tagName === 'SELECT' || el.tagName === 'TEXTAREA') el.required = isConsult;
    });
    if (isConsult) {
      var checked = form.querySelector('input[name="consultation_rating"]:checked');
      form.querySelectorAll('input[name="consultation_rating"]').forEach(function (el, idx) {
        el.required = idx === 0 && !checked;
      });
    }
  }
  if (category) {
    category.addEventListener('change', sync);
    sync();
  }
  form.querySelectorAll('[data-star-rating]').forEach(function (group) {
    var inputs = group.querySelectorAll('input[type="radio"]');
    function paint() {
      var val = 0;
      inputs.forEach(function (input) { if (input.checked) val = parseInt(input.value, 10); });
      inputs.forEach(function (input) {
        var star = input.parentElement.querySelector('span[aria-hidden]');
        if (star) star.classList.toggle('is-on', parseInt(input.value, 10) <= val);
      });
    }
    inputs.forEach(function (input) {
      input.addEventListener('change', paint);
    });
    paint();
  });
})();
</script>
@endpush
@endsection
