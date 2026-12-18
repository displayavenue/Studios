@extends('layouts.admin')
@section('title', 'Customer reviews')
@section('content')
<div class="admin-top">
    <h2>Customer reviews</h2>
    <div class="admin-actions">
        <a class="btn btn-secondary" href="{{ route('admin.reviews.index', ['status' => 'pending']) }}">Pending ({{ $counts['pending'] }})</a>
        <a class="btn btn-secondary" href="{{ route('admin.reviews.index', ['status' => 'published']) }}">Published ({{ $counts['published'] }})</a>
        <a class="btn btn-secondary" href="{{ route('admin.reviews.index', ['status' => 'rejected']) }}">Rejected ({{ $counts['rejected'] }})</a>
        <a class="btn btn-secondary" href="{{ route('admin.reviews.index', ['status' => 'all']) }}">All</a>
    </div>
</div>
<div class="admin-card">
<table class="admin-table">
<thead><tr><th>Author</th><th>Category</th><th>Rating</th><th>Doctor</th><th>Status</th><th>Submitted</th><th></th></tr></thead>
<tbody>
@forelse ($reviews as $review)
<tr>
<td>{{ $review->author_name }}<br><span class="badge">{{ $review->author_email }}</span></td>
<td>{{ $review->categoryLabel() }}</td>
<td>{{ $review->rating }}/5</td>
<td>{{ $review->doctor?->full_name ?: '—' }}</td>
<td><span class="badge">{{ $review->status }}</span></td>
<td>{{ $review->created_at?->timezone('Asia/Kolkata')->format('d M Y H:i') }}</td>
<td class="admin-actions"><a href="{{ route('admin.reviews.show', $review) }}">Review</a></td>
</tr>
@empty
<tr><td colspan="7">No reviews in this filter.</td></tr>
@endforelse
</tbody>
</table>
</div>
{{ $reviews->links() }}
@endsection
