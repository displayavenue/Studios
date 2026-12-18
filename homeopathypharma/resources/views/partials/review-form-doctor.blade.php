@php
    /** @var \App\Models\DoctorProfile $doctor */
    $formAction = $formAction ?? route('reviews.store');
    $redirectField = $redirectField ?? null;
@endphp
<form class="hp-reviews__form" method="post" action="{{ $formAction }}" enctype="multipart/form-data" data-review-form>
    @csrf
    <input type="hidden" name="category" value="consultation">
    <input type="hidden" name="doctor_profile_id" value="{{ $doctor->id }}">
    @if ($redirectField)
        <input type="hidden" name="return_to" value="{{ $redirectField }}">
    @endif

    <h3>Share your consultation experience</h3>
    <p class="hp-muted" style="margin:0;">Reviewing {{ $doctor->full_name }}. Individual patient experiences are not evidence of treatment effectiveness.</p>

    <label class="hp-label">Your name
        <input class="hp-input" type="text" name="author_name" value="{{ old('author_name') }}" placeholder="Enter your name" required maxlength="120">
    </label>

    <label class="hp-label">Email
        <input class="hp-input" type="email" name="author_email" value="{{ old('author_email') }}" placeholder="you@example.com" required maxlength="190">
    </label>

    <label class="hp-label">Order ID <span class="hp-muted">(optional, for verification)</span>
        <input class="hp-input" type="text" name="order_id" value="{{ old('order_id') }}" placeholder="Order ID" maxlength="80">
    </label>

    <fieldset class="hp-reviews__stars-field">
        <legend>Overall rating</legend>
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

    <div class="hp-reviews__doctor-block">
        <h4>Consultation experience</h4>
        <p class="hp-muted">These questions help other patients understand your consult experience.</p>

        <p class="hp-label" style="margin:0;"><strong>Doctor:</strong> {{ $doctor->full_name }}</p>

        <fieldset class="hp-reviews__stars-field">
            <legend>How would you rate your consultation experience?</legend>
            <div class="hp-reviews__star-pick" data-star-rating>
                @for ($i = 1; $i <= 5; $i++)
                    <label>
                        <input type="radio" name="consultation_rating" value="{{ $i }}" @checked((int) old('consultation_rating', 0) === $i) required>
                        <span aria-hidden="true">★</span>
                        <span class="hp-sr-only">{{ $i }} star{{ $i > 1 ? 's' : '' }}</span>
                    </label>
                @endfor
            </div>
        </fieldset>

        <label class="hp-label">How satisfied were you with the doctor's way of understanding your concerns?
            <select class="hp-input" name="understanding_satisfaction" required>
                <option value="">Select</option>
                <option value="very_satisfied" @selected(old('understanding_satisfaction') === 'very_satisfied')>Very satisfied</option>
                <option value="satisfied" @selected(old('understanding_satisfaction') === 'satisfied')>Satisfied</option>
                <option value="neutral" @selected(old('understanding_satisfaction') === 'neutral')>Neutral</option>
                <option value="not_satisfied" @selected(old('understanding_satisfaction') === 'not_satisfied')>Not satisfied</option>
            </select>
        </label>

        <label class="hp-label">Was the doctor able to explain your concerns and treatment approach clearly?
            <select class="hp-input" name="explanation_clarity" required>
                <option value="">Select</option>
                <option value="completely" @selected(old('explanation_clarity') === 'completely')>Yes, completely</option>
                <option value="some_extent" @selected(old('explanation_clarity') === 'some_extent')>To some extent</option>
                <option value="no" @selected(old('explanation_clarity') === 'no')>No</option>
            </select>
        </label>

        <label class="hp-label">How would you describe the doctor's behaviour and communication?
            <select class="hp-input" name="behaviour_communication" required>
                <option value="">Select</option>
                <option value="very_friendly" @selected(old('behaviour_communication') === 'very_friendly')>Very friendly and approachable</option>
                <option value="professional" @selected(old('behaviour_communication') === 'professional')>Professional and supportive</option>
                <option value="good" @selected(old('behaviour_communication') === 'good')>Good</option>
                <option value="needs_improvement" @selected(old('behaviour_communication') === 'needs_improvement')>Needs improvement</option>
            </select>
        </label>

        <label class="hp-label">Would you consider consulting this doctor again?
            <select class="hp-input" name="consult_again" required>
                <option value="">Select</option>
                <option value="definitely" @selected(old('consult_again') === 'definitely')>Definitely</option>
                <option value="maybe" @selected(old('consult_again') === 'maybe')>Maybe</option>
                <option value="no" @selected(old('consult_again') === 'no')>No</option>
            </select>
        </label>

        <label class="hp-label">Share your experience with the doctor
            <textarea class="hp-input" name="doctor_experience" rows="4" placeholder="Share your experience with the doctor..." required minlength="20" maxlength="4000">{{ old('doctor_experience') }}</textarea>
        </label>

        <label class="hp-label">Would you recommend this doctor to others?
            <select class="hp-input" name="recommend_doctor" required>
                <option value="">Select</option>
                <option value="yes" @selected(old('recommend_doctor') === 'yes')>Yes</option>
                <option value="maybe" @selected(old('recommend_doctor') === 'maybe')>Maybe</option>
                <option value="no" @selected(old('recommend_doctor') === 'no')>No</option>
            </select>
        </label>
    </div>

    <label class="hp-label">Short summary for the reviews page
        <textarea class="hp-input" name="body" rows="3" placeholder="A short summary of your consult experience..." required minlength="20" maxlength="4000">{{ old('body') }}</textarea>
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
