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
        ]);
    }

    /** Standalone shareable form — no site chrome / browsing. */
    public function share(SiteSettings $settings, ?string $doctorSlug = null): View
    {
        $doctor = null;
        if ($doctorSlug) {
            $doctor = DoctorProfile::query()
                ->publiclyListed()
                ->where('slug', $doctorSlug)
                ->firstOrFail();
        }

        return view('pages.review-share', [
            'settings' => $settings,
            'doctor' => $doctor,
        ]);
    }

    public function store(Request $request, MediaUploader $uploader): RedirectResponse
    {
        return $this->persist($request, $uploader);
    }

    public function storeShare(Request $request, MediaUploader $uploader): RedirectResponse
    {
        $request->merge(['return_to' => 'share']);

        return $this->persist($request, $uploader);
    }

    private function persist(Request $request, MediaUploader $uploader): RedirectResponse
    {
        $key = 'reviews:'.sha1((string) $request->ip());
        if (RateLimiter::tooManyAttempts($key, 8)) {
            return back()->withErrors(['review' => 'Please wait a few minutes before submitting another review.'])->withInput();
        }
        RateLimiter::hit($key, 600);

        $category = (string) $request->input('category');
        $isConsultation = $category === CustomerReview::CATEGORY_CONSULTATION;

        $rules = [
            'author_name' => ['required', 'string', 'max:120'],
            'author_email' => ['required', 'email', 'max:190'],
            'order_id' => ['nullable', 'string', 'max:80'],
            'category' => ['required', 'in:product,consultation,overall'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'body' => ['required', 'string', 'min:20', 'max:4000'],
            'photo' => ['nullable', 'image', 'max:5120'],
            'display_preference' => ['required', 'in:named,anonymous'],
            'return_to' => ['nullable', 'in:share,doctor'],
        ];

        if ($isConsultation) {
            $rules = array_merge($rules, [
                'doctor_profile_id' => ['required', 'exists:doctor_profiles,id'],
                'consultation_rating' => ['required', 'integer', 'min:1', 'max:5'],
                'understanding_satisfaction' => ['required', 'in:very_satisfied,satisfied,neutral,not_satisfied'],
                'explanation_clarity' => ['required', 'in:completely,some_extent,no'],
                'behaviour_communication' => ['required', 'in:very_friendly,professional,good,needs_improvement'],
                'consult_again' => ['required', 'in:definitely,maybe,no'],
                'doctor_experience' => ['required', 'string', 'min:20', 'max:4000'],
                'recommend_doctor' => ['required', 'in:yes,maybe,no'],
            ]);
        }

        $data = $request->validate($rules);
        $returnTo = (string) ($data['return_to'] ?? $request->input('return_to', ''));

        if ($isConsultation) {
            // Consultation surveys only from doctor pages / doctor share links.
            if (! in_array($returnTo, ['doctor', 'share'], true)) {
                return back()->withErrors(['category' => 'Consultation reviews are submitted from a doctor profile.'])->withInput();
            }

            $doctor = DoctorProfile::query()->publiclyListed()->whereKey($data['doctor_profile_id'])->first();
            if (! $doctor) {
                return back()->withErrors(['doctor_profile_id' => 'Please choose a listed doctor.'])->withInput();
            }
        } else {
            if (! in_array($data['category'], [CustomerReview::CATEGORY_PRODUCT, CustomerReview::CATEGORY_OVERALL], true)) {
                return back()->withErrors(['category' => 'Please choose Product or Overall experience.'])->withInput();
            }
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

        unset($data['return_to']);

        CustomerReview::query()->create([
            ...$data,
            'photo_media_id' => $photoId,
            'is_anonymous' => ($data['display_preference'] ?? 'named') === 'anonymous',
            'status' => CustomerReview::STATUS_PENDING,
            'ip_hash' => hash('sha256', (string) $request->ip()),
        ]);

        if ($returnTo === 'share') {
            $doctorId = $data['doctor_profile_id'] ?? null;
            if ($doctorId) {
                $slug = DoctorProfile::query()->whereKey($doctorId)->value('slug');

                return redirect()
                    ->route('reviews.share.doctor', ['doctorSlug' => $slug, 'submitted' => 1])
                    ->with('status', 'Thank you. Your review was submitted and will appear after our team verifies it.');
            }

            return redirect()
                ->route('reviews.share', ['submitted' => 1])
                ->with('status', 'Thank you. Your review was submitted and will appear after our team verifies it.');
        }

        if ($returnTo === 'doctor' && ! empty($data['doctor_profile_id'])) {
            $slug = DoctorProfile::query()->whereKey($data['doctor_profile_id'])->value('slug');

            return redirect()
                ->route('doctors.show', $slug)
                ->with('status', 'Thank you. Your review was submitted and will appear after our team verifies it.');
        }

        return redirect()
            ->route('reviews.index', ['submitted' => 1])
            ->with('status', 'Thank you. Your review was submitted and will appear after our team verifies it.');
    }
}
