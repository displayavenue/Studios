<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerReview;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerReviewController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'pending');
        if (! in_array($status, ['pending', 'published', 'rejected', 'all'], true)) {
            $status = 'pending';
        }

        $reviews = CustomerReview::query()
            ->with(['doctor', 'photo'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.reviews.index', [
            'reviews' => $reviews,
            'status' => $status,
            'counts' => [
                'pending' => CustomerReview::query()->pending()->count(),
                'published' => CustomerReview::query()->published()->count(),
                'rejected' => CustomerReview::query()->where('status', CustomerReview::STATUS_REJECTED)->count(),
            ],
        ]);
    }

    public function show(CustomerReview $review): View
    {
        $review->load(['doctor', 'photo', 'reviewer']);

        return view('admin.reviews.show', compact('review'));
    }

    public function approve(Request $request, CustomerReview $review, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'is_verified' => ['sometimes', 'boolean'],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $review->update([
            'status' => CustomerReview::STATUS_PUBLISHED,
            'published_at' => $review->published_at ?: now(),
            'reviewed_at' => now(),
            'reviewed_by' => $request->user()?->id,
            'is_verified' => $request->boolean('is_verified', true),
            'admin_note' => $data['admin_note'] ?? $review->admin_note,
        ]);
        $audit->log('customer_review.approved', $review);

        return redirect()->route('admin.reviews.index', ['status' => 'pending'])->with('status', 'Review published.');
    }

    public function reject(Request $request, CustomerReview $review, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $review->update([
            'status' => CustomerReview::STATUS_REJECTED,
            'reviewed_at' => now(),
            'reviewed_by' => $request->user()?->id,
            'admin_note' => $data['admin_note'] ?? $review->admin_note,
        ]);
        $audit->log('customer_review.rejected', $review);

        return redirect()->route('admin.reviews.index', ['status' => 'pending'])->with('status', 'Review rejected.');
    }

    public function destroy(CustomerReview $review, AuditLogger $audit): RedirectResponse
    {
        $audit->log('customer_review.deleted', $review, ['author' => $review->author_name]);
        $review->delete();

        return redirect()->route('admin.reviews.index')->with('status', 'Review deleted.');
    }
}
