<?php

namespace Tests\Feature;

use Database\Seeders\HomepageContentSeeder;
use Database\Seeders\HomepageSectionSeeder;
use Database\Seeders\SiteSettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageScrollRevealTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_marks_hero_collections_and_testimonials_for_scroll_reveal(): void
    {
        $this->seed(SiteSettingsSeeder::class);
        $this->seed(HomepageSectionSeeder::class);
        $this->seed(HomepageContentSeeder::class);

        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('data-hp-reveal', $html);
        $this->assertStringContainsString('data-hp-hero', $html);
        $this->assertStringContainsString('data-hp-hero-line', $html);
        $this->assertStringContainsString('hero-doctors-only', $html);
        $this->assertStringContainsString('A More Personal', $html);
        $this->assertStringContainsString('Approach to Healthcare.', $html);
        $this->assertStringNotContainsString('PRODUCT • CONSULTATION • CARE', $html);
        $this->assertMatchesRegularExpression('/hp-collection-card[^>]*data-hp-reveal/', $html);
        $this->assertMatchesRegularExpression('/hp-testimonial-card[^>]*data-hp-reveal/', $html);
        $this->assertStringContainsString('IntersectionObserver', $html);
        $this->assertStringNotContainsString('hp-hero-banner__hit', $html);
    }
}
