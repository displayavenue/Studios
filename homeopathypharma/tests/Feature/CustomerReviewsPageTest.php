<?php

namespace Tests\Feature;

use App\Models\CustomerReview;
use App\Models\DoctorProfile;
use App\Models\User;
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
            ->assertSee('Published reviews will appear here', false);
    }

    public function test_submitted_review_stays_pending_until_admin_approves(): void
    {
        $this->seed(SiteSettingsSeeder::class);
        $this->seed(ReviewDoctorsSeeder::class);

        $doctor = DoctorProfile::query()->where('slug', 'dr-prem')->firstOrFail();

        $this->post(route('reviews.store'), [
            'author_name' => 'Riya Shah',
            'author_email' => 'riya@example.test',
            'order_id' => 'ORD-100',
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
        ])->assertRedirect(route('reviews.index', ['submitted' => 1]));

        $this->assertDatabaseHas('customer_reviews', [
            'author_email' => 'riya@example.test',
            'status' => 'pending',
            'doctor_profile_id' => $doctor->id,
        ]);

        $this->get(route('reviews.index'))
            ->assertOk()
            ->assertDontSee('The consult felt calm and organised', false);

        $this->get(route('doctors.show', 'dr-prem'))
            ->assertOk()
            ->assertSee('Patient experiences', false)
            ->assertDontSee('Dr. Prem listened carefully', false);

        $admin = User::factory()->create(['is_admin' => true]);
        $review = CustomerReview::query()->where('author_email', 'riya@example.test')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.reviews.approve', $review), ['is_verified' => '1'])
            ->assertRedirect();

        $this->assertDatabaseHas('customer_reviews', [
            'id' => $review->id,
            'status' => 'published',
            'is_verified' => 1,
        ]);

        $this->get(route('reviews.index'))
            ->assertOk()
            ->assertSee('Riya Shah', false)
            ->assertSee('The consult felt calm and organised', false);

        $this->get(route('doctors.show', 'dr-prem'))
            ->assertOk()
            ->assertSee('Dr. Prem listened carefully', false)
            ->assertSee('not evidence of treatment effectiveness', false);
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

    public function test_review_form_lists_seeded_doctors_dynamically(): void
    {
        $this->seed(SiteSettingsSeeder::class);
        $this->seed(ReviewDoctorsSeeder::class);

        $this->get(route('reviews.index'))
            ->assertOk()
            ->assertSee('Dr. Prem', false)
            ->assertSee('Dr. Mukesh', false)
            ->assertSee('Dr. Surekha', false);
    }
}
