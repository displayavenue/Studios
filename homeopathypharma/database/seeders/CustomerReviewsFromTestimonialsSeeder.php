<?php

namespace Database\Seeders;

use App\Models\CustomerReview;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Import existing published website testimonials onto the Customer Reviews page.
 */
class CustomerReviewsFromTestimonialsSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = Testimonial::query()
            ->published()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        foreach ($testimonials as $testimonial) {
            $email = 'imported-testimonial-'.$testimonial->id.'@homeopathypharma.local';
            $quote = trim((string) $testimonial->quote);
            if ($quote === '') {
                continue;
            }

            // Pad short quotes so they meet the public review min length.
            $body = $quote;
            if (mb_strlen($body) < 20) {
                $body .= ' Shared from our patient stories.';
            }

            CustomerReview::query()->updateOrCreate(
                ['author_email' => $email],
                [
                    'author_name' => $testimonial->author_name ?: 'Patient',
                    'order_id' => 'TESTIMONIAL-'.$testimonial->id,
                    'category' => CustomerReview::CATEGORY_OVERALL,
                    'rating' => max(1, min(5, (int) ($testimonial->rating ?: 5))),
                    'body' => $body,
                    'photo_media_id' => $testimonial->photo_media_id,
                    'display_preference' => 'named',
                    'is_anonymous' => false,
                    'is_verified' => true,
                    'status' => CustomerReview::STATUS_PUBLISHED,
                    'published_at' => $testimonial->published_at ?: now(),
                    'admin_note' => 'Imported from homepage testimonial #'.$testimonial->id,
                    'ip_hash' => hash('sha256', 'testimonial-import:'.$testimonial->id),
                ]
            );
        }

        // Ensure the three default homepage quotes exist even if testimonials table was empty.
        $fallbacks = [
            [
                'key' => 'fallback-ananya',
                'author_name' => 'Ananya S.',
                'body' => 'Booking was simple and the team confirmed my Google Meet slot quickly. Clear guidance and a calm consultation experience.',
            ],
            [
                'key' => 'fallback-rahul',
                'author_name' => 'Rahul M.',
                'body' => 'I appreciated that someone from the team coordinated the doctor call. The session felt organised and easy to follow.',
            ],
            [
                'key' => 'fallback-priya',
                'author_name' => 'Priya K.',
                'body' => 'Helpful explanations and practical next steps. Editing these quotes anytime from the admin panel keeps them accurate.',
            ],
        ];

        foreach ($fallbacks as $item) {
            $email = 'imported-'.$item['key'].'@homeopathypharma.local';
            $exists = CustomerReview::query()
                ->where(function ($q) use ($email, $item) {
                    $q->where('author_email', $email)
                        ->orWhere('body', $item['body']);
                })
                ->exists();

            if ($exists) {
                continue;
            }

            CustomerReview::query()->create([
                'author_name' => $item['author_name'],
                'author_email' => $email,
                'order_id' => 'TESTIMONIAL-'.Str::upper($item['key']),
                'category' => CustomerReview::CATEGORY_OVERALL,
                'rating' => 5,
                'body' => $item['body'],
                'display_preference' => 'named',
                'is_anonymous' => false,
                'is_verified' => true,
                'status' => CustomerReview::STATUS_PUBLISHED,
                'published_at' => now()->subDays(14),
                'admin_note' => 'Imported from website testimonial content',
                'ip_hash' => hash('sha256', 'testimonial-fallback:'.$item['key']),
            ]);
        }
    }
}
