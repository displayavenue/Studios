@php
    $formAction = $formAction ?? route('reviews.store');
    $redirectField = $redirectField ?? null;
@endphp
<form class="hp-reviews__form" method="post" action="{{ $formAction }}" enctype="multipart/form-data" data-review-form>
    @csrf
    @if ($redirectField)
        <input type="hidden" name="return_to" value="{{ $redirectField }}">
    @endif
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
        <select class="hp-input" name="category" required>
            <option value="" disabled @selected(old('category') === null)>Select an experience</option>
            <option value="product" @selected(old('category') === 'product')>Product</option>
            <option value="overall" @selected(old('category') === 'overall')>Overall experience</option>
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
