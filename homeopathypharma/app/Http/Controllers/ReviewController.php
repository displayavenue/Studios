<?php

namespace App\Http\Controllers;

use App\Models\CustomerReview;
use App\Models\DoctorProfile;
use App\Services\MediaUploader;
use App\Services\SiteSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request, SiteSettings $settings): View
    {
        $filter = (string) $request->query('filter', 'all');
        $sort = (string) $request->query('sort', 'recent');
        $category = CustomerReview::categoryFromFilter($filter);

        $base = CustomerReview::query()->published();

        $total = (clone $base)->count();
        $verified = (clone $base)->where('is_verified', true)->count();
        $average = round((float) ((clone $base)->avg('rating') ?: 0), 1);

        $reviews = CustomerReview::query()
            ->published()
            ->with(['doctor', 'photo'])
            ->when($category, fn ($q) => $q->where('category', $category))
            ->when($sort === 'rating', fn ($q) => $q->orderByDesc('rating')->orderByDesc('published_at'))
            ->when($sort !== 'rating', fn ($q) => $q->orderByDesc('published_at'))
            ->paginate(12)
            ->withQueryString();

        return view('pages.reviews', [
            'settings' => $settings,
            'reviews' => $reviews,
            'filter' => in_array($filter, ['all', 'products', 'consultations', 'service'], true) ? $filter : 'all',
            'sort' => in_array($sort, ['recent', 'rating'], true) ? $sort : 'recent',
            'stats' => [
                'total' => $total,
                'average' => $average > 0 ? number_format($average, 1) : '—',
                'verified' => $verified,
            ],
            'doctors' => DoctorProfile::query()->publiclyListed()->orderBy('full_name')->get(['id', 'full_name', 'slug']),
        ]);
    }

    public function store(Request $request, MediaUploader $uploader): RedirectResponse
    {
        $key = 'reviews:'.sha1((string) $request->ip());
        if (RateLimiter::tooManyAttempts($key, 8)) {
            return back()->withErrors(['review' => 'Please wait a few minutes before submitting another review.'])->withInput();
        }
        RateLimiter::hit($key, 600);

        $data = $request->validate([
            'author_name' => ['required', 'string', 'max:120'],
            'author_email' => ['required', 'email', 'max:190'],
            'order_id' => ['nullable', 'string', 'max:80'],
            'category' => ['required', 'in:product,consultation,overall'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'body' => ['required', 'string', 'min:20', 'max:4000'],
            'photo' => ['nullable', 'image', 'max:5120'],
            'doctor_profile_id' => ['nullable', 'required_if:category,consultation', 'exists:doctor_profiles,id'],
            'consultation_rating' => ['nullable', 'required_if:category,consultation', 'integer', 'min:1', 'max:5'],
            'understanding_satisfaction' => ['nullable', 'required_if:category,consultation', 'in:very_satisfied,satisfied,neutral,not_satisfied'],
            'explanation_clarity' => ['nullable', 'required_if:category,consultation', 'in:completely,some_extent,no'],
            'behaviour_communication' => ['nullable', 'required_if:category,consultation', 'in:very_friendly,professional,good,needs_improvement'],
            'consult_again' => ['nullable', 'required_if:category,consultation', 'in:definitely,maybe,no'],
            'doctor_experience' => ['nullable', 'required_if:category,consultation', 'string', 'min:20', 'max:4000'],
            'recommend_doctor' => ['nullable', 'required_if:category,consultation', 'in:yes,maybe,no'],
            'display_preference' => ['required', 'in:named,anonymous'],
        ]);

        if (($data['category'] ?? '') === CustomerReview::CATEGORY_CONSULTATION) {
            $doctor = DoctorProfile::query()->publiclyListed()->whereKey($data['doctor_profile_id'])->first();
            if (! $doctor) {
                return back()->withErrors(['doctor_profile_id' => 'Please choose a listed doctor.'])->withInput();
            }
        } else {
            $data['doctor_profile_id'] = null;
            $data['consultation_rating'] = null;
            $data['understanding_satisfaction'] = null;
            $data['explanation_clarity'] = null;
            $data['behaviour_communication'] = null;
            $data['consult_again'] = null;
            $data['doctor_experience'] = null;
            $data['recommend_doctor'] = null;
        }

        $photoId = null;
        if ($request->hasFile('photo')) {
            $photoId = $uploader->upload($request->file('photo'), $request->user()?->id, 'Customer review photo')->id;
        }

        CustomerReview::query()->create([
            ...$data,
            'photo_media_id' => $photoId,
            'is_anonymous' => ($data['display_preference'] ?? 'named') === 'anonymous',
            'status' => CustomerReview::STATUS_PENDING,
            'ip_hash' => hash('sha256', (string) $request->ip()),
        ]);

        return redirect()
            ->route('reviews.index', ['submitted' => 1])
            ->with('status', 'Thank you. Your review was submitted and will appear after our team verifies it.');
    }
}
