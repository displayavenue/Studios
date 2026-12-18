<?php

namespace Tests\Feature;

use App\Models\CustomerReview;
use App\Models\DoctorProfile;
use App\Models\User;
use Database\Seeders\CustomerReviewsFromTestimonialsSeeder;
use Database\Seeders\HomepageContentSeeder;
use Database\Seeders\ReviewDoctorsSeeder;
use Database\Seeders\SiteSettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerReviewsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_reviews_page_is_linked_under_more_and_shows_empty_state(): void
    {
        $this->seed(SiteSettingsSeeder::class);

        $html = $this->get(route('home'))->assertOk()->getContent();
        $this->assertMatchesRegularExpression(
            '/More[\s\S]*?About Us[\s\S]*?Contact Us[\s\S]*?Reviews[\s\S]*?Track Order/i',
            $html
        );

        $this->get(route('reviews.index'))
            ->assertOk()
            ->assertSee('Experiences that inspire trust', false)
            ->assertSee('Write a Review', false)
            ->assertSee('Share your experience', false)
            ->assertSee('Published reviews will appear here', false)
            ->assertDontSee('Consultation experience', false)
            ->assertDontSee('Which doctor did you consult', false);
    }

    public function test_consultation_form_lives_on_doctor_profile_not_main_reviews(): void
    {
        $this->seed(SiteSettingsSeeder::class);
        $this->seed(ReviewDoctorsSeeder::class);

        $this->get(route('reviews.index'))
            ->assertOk()
            ->assertDontSee('Consultation experience', false)
            ->assertDontSee('name="consultation_rating"', false);

        $this->get(route('doctors.show', 'dr-prem'))
            ->assertOk()
            ->assertSee('Patient experiences', false)
            ->assertSee('Consultation experience', false)
            ->assertSee('Share your consultation experience', false)
            ->assertSee('Dr. Prem', false);
    }

    public function test_submitted_product_review_stays_pending_until_admin_approves(): void
    {
        $this->seed(SiteSettingsSeeder::class);

        $this->post(route('reviews.store'), [
            'author_name' => 'Riya Shah',
            'author_email' => 'riya@example.test',
            'order_id' => 'ORD-100',
            'category' => 'product',
            'rating' => 5,
            'body' => 'Packaging was neat and delivery felt organised from checkout to doorstep.',
            'display_preference' => 'named',
        ])->assertRedirect(route('reviews.index', ['submitted' => 1]));

        $this->assertDatabaseHas('customer_reviews', [
            'author_email' => 'riya@example.test',
            'status' => 'pending',
            'category' => 'product',
        ]);

        $this->get(route('reviews.index'))
            ->assertOk()
            ->assertDontSee('Packaging was neat and delivery', false);

        $admin = User::factory()->create(['is_admin' => true]);
        $review = CustomerReview::query()->where('author_email', 'riya@example.test')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.reviews.approve', $review), ['is_verified' => '1'])
            ->assertRedirect();

        $this->get(route('reviews.index'))
            ->assertOk()
            ->assertSee('Riya Shah', false)
            ->assertSee('Packaging was neat and delivery', false);
    }

    public function test_consultation_review_from_doctor_page_publishes_to_profile(): void
    {
        $this->seed(SiteSettingsSeeder::class);
        $this->seed(ReviewDoctorsSeeder::class);

        $doctor = DoctorProfile::query()->where('slug', 'dr-prem')->firstOrFail();

        $this->post(route('reviews.store'), [
            'author_name' => 'Riya Shah',
            'author_email' => 'riya-consult@example.test',
            'category' => 'consultation',
            'rating' => 5,
            'body' => 'The consult felt calm and organised from booking through the Meet call.',
            'doctor_profile_id' => $doctor->id,
            'consultation_rating' => 5,
            'understanding_satisfaction' => 'very_satisfied',
            'explanation_clarity' => 'completely',
            'behaviour_communication' => 'professional',
            'consult_again' => 'definitely',
            'doctor_experience' => 'Dr. Prem listened carefully and explained the approach clearly.',
            'recommend_doctor' => 'yes',
            'display_preference' => 'named',
            'return_to' => 'doctor',
        ])->assertRedirect(route('doctors.show', 'dr-prem'));

        $this->assertDatabaseHas('customer_reviews', [
            'author_email' => 'riya-consult@example.test',
            'status' => 'pending',
            'doctor_profile_id' => $doctor->id,
        ]);

        $admin = User::factory()->create(['is_admin' => true]);
        $review = CustomerReview::query()->where('author_email', 'riya-consult@example.test')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.reviews.approve', $review), ['is_verified' => '1'])
            ->assertRedirect();

        $this->get(route('reviews.index'))
            ->assertOk()
            ->assertSee('Riya Shah', false)
            ->assertSee('The consult felt calm and organised', false);

        $this->get(route('doctors.show', 'dr-prem'))
            ->assertOk()
            ->assertSee('Dr. Prem listened carefully', false)
            ->assertSee('not evidence of treatment effectiveness', false);
    }

    public function test_main_reviews_form_rejects_consultation_category(): void
    {
        $this->seed(SiteSettingsSeeder::class);
        $this->seed(ReviewDoctorsSeeder::class);

        $doctor = DoctorProfile::query()->where('slug', 'dr-prem')->firstOrFail();

        $this->from(route('reviews.index'))
            ->post(route('reviews.store'), [
                'author_name' => 'Blocked User',
                'author_email' => 'blocked@example.test',
                'category' => 'consultation',
                'rating' => 5,
                'body' => 'Trying to submit a consultation review from the main page.',
                'doctor_profile_id' => $doctor->id,
                'consultation_rating' => 5,
                'understanding_satisfaction' => 'satisfied',
                'explanation_clarity' => 'completely',
                'behaviour_communication' => 'good',
                'consult_again' => 'maybe',
                'doctor_experience' => 'This should not be accepted from the main reviews form.',
                'recommend_doctor' => 'maybe',
                'display_preference' => 'named',
            ])
            ->assertRedirect(route('reviews.index'))
            ->assertSessionHasErrors();

        $this->assertDatabaseMissing('customer_reviews', [
            'author_email' => 'blocked@example.test',
        ]);
    }

    public function test_standalone_share_link_has_no_site_chrome(): void
    {
        $this->seed(SiteSettingsSeeder::class);

        $html = $this->get(route('reviews.share'))
            ->assertOk()
            ->assertSee('We\'d love to hear from you', false)
            ->assertSee('Share your experience', false)
            ->assertDontSee('Consultation experience', false)
            ->getContent();

        $this->assertStringNotContainsString('hp-site-header', $html);
        $this->assertStringNotContainsString('hp-site-footer', $html);
        $this->assertStringNotContainsString('Track Order', $html);
        $this->assertStringContainsString('noindex', $html);
    }

    public function test_standalone_doctor_share_link_shows_consultation_form(): void
    {
        $this->seed(SiteSettingsSeeder::class);
        $this->seed(ReviewDoctorsSeeder::class);

        $this->get(route('reviews.share.doctor', 'dr-prem'))
            ->assertOk()
            ->assertSee('Consultation experience', false)
            ->assertSee('Dr. Prem', false)
            ->assertDontSee('Track Order', false);
    }

    public function test_standalone_share_submission_stays_on_share_page(): void
    {
        $this->seed(SiteSettingsSeeder::class);

        $this->post(route('reviews.share.store'), [
            'author_name' => 'Share Patient',
            'author_email' => 'share@example.test',
            'category' => 'overall',
            'rating' => 4,
            'body' => 'Shared this review from the patient-only leave-review link.',
            'display_preference' => 'named',
        ])->assertRedirect(route('reviews.share', ['submitted' => 1]));

        $this->assertDatabaseHas('customer_reviews', [
            'author_email' => 'share@example.test',
            'status' => 'pending',
        ]);
    }

    public function test_anonymous_display_hides_name_when_published(): void
    {
        $this->seed(SiteSettingsSeeder::class);

        $review = CustomerReview::query()->create([
            'author_name' => 'Hidden Name',
            'author_email' => 'hidden@example.test',
            'category' => 'overall',
            'rating' => 4,
            'body' => 'Service felt organised and the team answered quickly.',
            'display_preference' => 'anonymous',
            'is_anonymous' => true,
            'status' => 'published',
            'published_at' => now(),
            'is_verified' => true,
        ]);

        $this->get(route('reviews.index'))
            ->assertOk()
            ->assertSee('Anonymous patient', false)
            ->assertDontSee('Hidden Name', false)
            ->assertSee($review->body, false);
    }

    public function test_existing_testimonials_appear_on_reviews_page(): void
    {
        $this->seed(SiteSettingsSeeder::class);
        $this->seed(HomepageContentSeeder::class);
        $this->seed(CustomerReviewsFromTestimonialsSeeder::class);

        $this->get(route('reviews.index'))
            ->assertOk()
            ->assertSee('Ananya S.', false)
            ->assertSee('Booking was simple and the team confirmed', false)
            ->assertSee('Rahul M.', false)
            ->assertSee('Priya K.', false);
    }
}
