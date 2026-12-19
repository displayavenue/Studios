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
        $this->assertStringContainsString('hp-hero-banner--art', $html);
        $this->assertStringContainsString('hp-hero-banner__line-mask', $html);
        $this->assertStringContainsString('hp-hero-banner__hit', $html);
        $this->assertStringContainsString('hero-personal-doctors', $html);
        $this->assertStringNotContainsString('hp-hero-banner--split', $html);
        $this->assertMatchesRegularExpression('/hp-collection-card[^>]*data-hp-reveal/', $html);
        $this->assertMatchesRegularExpression('/hp-testimonial-card[^>]*data-hp-reveal/', $html);
        $this->assertMatchesRegularExpression('/hp-trust-strip__item[^>]*data-hp-reveal/', $html);
        $this->assertStringContainsString('id="trusted-brands"', $html);
        $this->assertMatchesRegularExpression('/id="trusted-brands"[\s\S]*?hp-section-head[^>]*data-hp-reveal/', $html);
        $this->assertMatchesRegularExpression('/hp-trust-strip__icon[^>]*>[\s\S]*?<svg/', $html);
        $this->assertStringContainsString('IntersectionObserver', $html);
        $this->assertStringContainsString('requestAnimationFrame', $html);
    }
}
