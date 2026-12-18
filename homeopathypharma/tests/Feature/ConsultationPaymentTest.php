<?php

namespace Tests\Feature;

use App\Models\ConsultationRequest;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\HomepageContentSeeder;
use Database\Seeders\SiteSettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConsultationPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_consultation_request_goes_to_schedule_then_payment(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-24 10:00:00', 'Asia/Kolkata'));

        $this->seed(SiteSettingsSeeder::class);
        $this->seed(HomepageContentSeeder::class);

        $response = $this->post(route('consultations.store', 'dr-kavita-deshmukh'), [
            'patient_name' => 'Pay Patient',
            'patient_phone' => '9888888888',
            'concern' => 'Ongoing cough',
            'terms' => '1',
        ]);

        $consultation = ConsultationRequest::query()->where('patient_name', 'Pay Patient')->firstOrFail();
        $response->assertRedirect(route('consultations.schedule', $consultation));

        $schedule = $this->get(route('consultations.schedule', $consultation));
        $schedule->assertOk();
        $schedule->assertSee('Choose your preferred slot', false);
        $schedule->assertSee('1 Dec', false); // 7 days after 24 Nov
        $schedule->assertSee('Continue to payment', false);

        $this->post(route('consultations.schedule.save', $consultation), [
            'preferred_date' => '2026-11-28',
            'preferred_time' => '16:00',
        ])->assertRedirect(route('consultations.pay', $consultation));

        $this->assertStringContainsString('28 Nov 2026', (string) $consultation->fresh()->preferred_window);
        $this->assertStringContainsString('4:00 PM', (string) $consultation->fresh()->preferred_window);

        $pay = $this->get(route('consultations.pay', $consultation));
        $pay->assertOk();
        $pay->assertSee('Pay consultation fee', false);
        $pay->assertSee('₹999', false);
        $pay->assertSee('4:00 PM', false);
        $pay->assertSee('Pay ₹999 (test)', false);

        $this->assertSame('pending', $consultation->fresh()->payment_status);
        $this->assertDatabaseHas('payments', [
            'consultation_request_id' => $consultation->id,
            'amount_paise' => 99900,
            'provider' => 'test',
            'status' => 'pending',
        ]);
    }

    public function test_homepage_book_now_redirects_to_schedule(): void
    {
        $this->seed(SiteSettingsSeeder::class);

        $response = $this->post(route('contact.store'), [
            'name' => 'Banner Patient',
            'contact' => '9876501234',
            'email' => 'banner@example.com',
            'concern' => 'Migraine',
            'side_effects' => 'None',
            'message' => 'Need help with headaches',
            'consent' => '1',
            'context' => 'Homepage consult banner',
            'lead_form' => 'consult_banner',
        ]);

        $consultation = ConsultationRequest::query()->where('patient_name', 'Banner Patient')->firstOrFail();
        $response->assertRedirect(route('consultations.schedule', $consultation));
        $this->assertSame('homepage_banner', $consultation->source);
        $this->assertSame('unpaid', $consultation->payment_status);
        $this->assertNull($consultation->doctor_profile_id);
    }

    public function test_test_payment_marks_consultation_paid_and_shows_confirmation(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-24 10:00:00', 'Asia/Kolkata'));

        $this->seed(SiteSettingsSeeder::class);
        $this->seed(HomepageContentSeeder::class);

        $this->post(route('consultations.store', 'dr-kavita-deshmukh'), [
            'patient_name' => 'Paid Patient',
            'patient_phone' => '9777777777',
            'concern' => 'Skin rash',
            'terms' => '1',
        ]);

        $consultation = ConsultationRequest::query()->where('patient_name', 'Paid Patient')->firstOrFail();

        $this->post(route('consultations.schedule.save', $consultation), [
            'preferred_date' => '2026-11-26',
            'preferred_time' => '11:00',
        ])->assertRedirect(route('consultations.pay', $consultation));

        $this->get(route('consultations.pay', $consultation))->assertOk();

        $this->post(route('consultations.confirm-test', $consultation))
            ->assertRedirect();

        $this->assertSame('paid', $consultation->fresh()->payment_status);
        $this->assertNotNull($consultation->fresh()->paid_at);

        $this->get(route('consultations.confirmation', $consultation))
            ->assertOk()
            ->assertSee('Booking confirmed', false)
            ->assertSee('paid', false)
            ->assertSee('11:00 AM', false);
    }

    public function test_admin_can_see_consultation_payment_ledger(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-24 10:00:00', 'Asia/Kolkata'));

        $this->seed(SiteSettingsSeeder::class);
        $this->seed(HomepageContentSeeder::class);

        $admin = User::factory()->create(['is_admin' => true]);

        $this->post(route('consultations.store', 'dr-kavita-deshmukh'), [
            'patient_name' => 'Ledger Patient',
            'patient_phone' => '9666666666',
            'concern' => 'Fever',
            'terms' => '1',
        ]);

        $consultation = ConsultationRequest::query()->where('patient_name', 'Ledger Patient')->firstOrFail();

        $this->post(route('consultations.schedule.save', $consultation), [
            'preferred_date' => '2026-11-26',
            'preferred_time' => '11:00',
        ]);
        $this->get(route('consultations.pay', $consultation));
        $this->post(route('consultations.confirm-test', $consultation));

        $this->actingAs($admin)
            ->get(route('admin.consultation-payments.index'))
            ->assertOk()
            ->assertSee('Ledger Patient', false)
            ->assertSee('9666666666', false)
            ->assertSee('₹999', false)
            ->assertSee('Paid at', false);

        $this->actingAs($admin)
            ->get(route('admin.consultations.index', ['payment_status' => 'paid']))
            ->assertOk()
            ->assertSee('Ledger Patient', false)
            ->assertSee('9666666666', false);
    }

    public function test_account_user_sees_their_booked_consultations(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-24 10:00:00', 'Asia/Kolkata'));

        $this->seed(SiteSettingsSeeder::class);
        $this->seed(HomepageContentSeeder::class);

        $user = User::factory()->create([
            'is_admin' => false,
            'phone' => '9555555555',
            'name' => 'Account Holder',
        ]);

        $this->actingAs($user)->post(route('consultations.store', 'dr-kavita-deshmukh'), [
            'patient_name' => 'Account Holder',
            'patient_phone' => '9555555555',
            'concern' => 'Allergy',
            'terms' => '1',
        ]);

        $consultation = ConsultationRequest::query()->where('patient_phone', '9555555555')->firstOrFail();
        $this->assertSame($user->id, $consultation->user_id);

        $this->post(route('consultations.schedule.save', $consultation), [
            'preferred_date' => '2026-11-27',
            'preferred_time' => '15:00',
        ]);
        $this->get(route('consultations.pay', $consultation));
        $this->post(route('consultations.confirm-test', $consultation));

        $this->actingAs($user)
            ->get(route('account.consultations'))
            ->assertOk()
            ->assertSee($consultation->number, false)
            ->assertSee('Account Holder', false)
            ->assertSee('9555555555', false)
            ->assertSee('₹999', false)
            ->assertSee('paid', false);

        $this->actingAs($user)
            ->get(route('account.consultations.show', $consultation))
            ->assertOk()
            ->assertSee('Preferred slot', false)
            ->assertSee('3:00 PM', false);
    }

    public function test_account_claims_guest_consultation_by_phone(): void
    {
        $this->seed(SiteSettingsSeeder::class);

        $guest = ConsultationRequest::query()->create([
            'number' => 'CR-GUEST001',
            'doctor_profile_id' => null,
            'user_id' => null,
            'patient_name' => 'Guest Booker',
            'patient_phone' => '9444444444',
            'patient_email' => null,
            'concern' => 'Cold',
            'preferred_window' => '25 Nov 2026 · 10:00 AM IST',
            'fee_paise' => 99900,
            'payment_status' => 'paid',
            'paid_at' => now(),
            'status' => 'pending',
            'source' => 'homepage_banner',
        ]);

        $user = User::factory()->create([
            'is_admin' => false,
            'phone' => '9444444444',
        ]);

        $this->actingAs($user)
            ->get(route('account.consultations'))
            ->assertOk()
            ->assertSee('Guest Booker', false)
            ->assertSee('CR-GUEST001', false);

        $this->assertSame($user->id, $guest->fresh()->user_id);
    }
}
