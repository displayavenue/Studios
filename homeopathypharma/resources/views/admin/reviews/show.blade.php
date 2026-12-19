@extends('layouts.admin')
@section('title', 'Review #'.$review->id)
@section('content')
<div class="admin-top">
    <h2>Review #{{ $review->id }}</h2>
    <div class="admin-actions">
        <a class="btn btn-secondary" href="{{ route('admin.reviews.index', ['status' => $review->status]) }}">Back</a>
    </div>
</div>
<div class="admin-card admin-form">
    <p><strong>Status:</strong> {{ $review->status }} · <strong>Submitted:</strong> {{ $review->created_at?->timezone('Asia/Kolkata')->format('d M Y H:i') }} IST</p>
    <p><strong>Name:</strong> {{ $review->author_name }} @if($review->is_anonymous)(anonymous display)@endif</p>
    <p><strong>Email:</strong> {{ $review->author_email }}</p>
    <p><strong>Order ID:</strong> {{ $review->order_id ?: '—' }}</p>
    <p><strong>Category:</strong> {{ $review->categoryLabel() }} · <strong>Rating:</strong> {{ $review->rating }}/5</p>
    <p><strong>Display:</strong> {{ $review->display_preference }}</p>
    <p style="white-space:pre-wrap;"><strong>Review:</strong><br>{{ $review->body }}</p>
    @if ($review->photo)
        <p><img src="{{ $review->photo->publicUrl() }}" alt="" style="max-width:240px;border-radius:0.5rem;"></p>
    @endif

    @if ($review->category === 'consultation')
        <hr>
        <h3>Doctor consultation details</h3>
        <p><strong>Doctor:</strong> {{ $review->doctor?->full_name ?: '—' }}</p>
        <p><strong>Consultation rating:</strong> {{ $review->consultation_rating }}/5</p>
        <p><strong>Understanding:</strong> {{ $review->understanding_satisfaction }}</p>
        <p><strong>Explanation:</strong> {{ $review->explanation_clarity }}</p>
        <p><strong>Behaviour:</strong> {{ $review->behaviour_communication }}</p>
        <p><strong>Consult again:</strong> {{ $review->consult_again }}</p>
        <p><strong>Recommend:</strong> {{ $review->recommend_doctor }}</p>
        <p style="white-space:pre-wrap;"><strong>Doctor experience:</strong><br>{{ $review->doctor_experience }}</p>
    @endif

    @if ($review->status === 'pending')
        <form method="post" action="{{ route('admin.reviews.approve', $review) }}" class="admin-form" style="margin-top:1rem;">
            @csrf
            <label style="display:flex;gap:0.5rem;align-items:center;"><input type="checkbox" name="is_verified" value="1" checked> Mark as verified customer</label>
            <label>Admin note <textarea name="admin_note">{{ old('admin_note', $review->admin_note) }}</textarea></label>
            <div class="admin-actions">
                <button class="btn btn-primary" type="submit">Approve &amp; publish</button>
            </div>
        </form>
        <form method="post" action="{{ route('admin.reviews.reject', $review) }}" class="admin-form" style="margin-top:0.75rem;">
            @csrf
            <label>Rejection note <textarea name="admin_note">{{ old('admin_note', $review->admin_note) }}</textarea></label>
            <div class="admin-actions">
                <button class="btn btn-danger" type="submit">Reject</button>
            </div>
        </form>
    @endif

    <form method="post" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('Delete this review permanently?');" style="margin-top:1rem;">
        @csrf @method('DELETE')
        <button class="btn btn-danger" type="submit">Delete</button>
    </form>
</div>
@endsection
