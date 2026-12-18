<?php

namespace Tests\Feature;

use Database\Seeders\HealthLibrarySeeder;
use Database\Seeders\SiteSettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HealthLibraryPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_shows_featured_cards_topics_and_reading_time(): void
    {
        $this->seed(SiteSettingsSeeder::class);
        $this->seed(HealthLibrarySeeder::class);

        $response = $this->get(route('health-library.index'));
        $response->assertOk();
        $response->assertSee('Health Library', false);
        $response->assertSee('Guides and educational reading from our team.', false);
        $response->assertSee('View all posts', false);
        $response->assertSee('Explore by Topic', false);
        $response->assertSeeText('Understanding Your Health');
        $response->assertSeeText("Women's & Men's Wellness");
        $response->assertSeeText('Everyday Wellness');
        $response->assertSeeText('Seasonal & Preventive Health');
        $response->assertSeeText('Thyroid Problems: Signs You Should Know');
        $response->assertSeeText('min read');
        $response->assertSeeText('Read article');
    }

    public function test_view_all_lists_featured_posts(): void
    {
        $this->seed(SiteSettingsSeeder::class);
        $this->seed(HealthLibrarySeeder::class);

        $response = $this->get(route('health-library.index', ['view' => 'all']));
        $response->assertOk();
        $response->assertSeeText('Understanding Insulin Resistance');
        $response->assertSeeText("Sleep Problems: Why Can't You Fall Asleep?");
    }

    public function test_category_filter_lists_topic_articles(): void
    {
        $this->seed(SiteSettingsSeeder::class);
        $this->seed(HealthLibrarySeeder::class);

        $response = $this->get(route('health-library.index', [
            'category' => 'understanding-your-health',
        ]));
        $response->assertOk();
        $response->assertSeeText("Understanding Your Body's Immune System");
        $response->assertSeeText('Why Does Your Body Need Protein?');
        $response->assertDontSee('Staying Healthy During Monsoon', false);
    }

    public function test_article_show_includes_reading_time(): void
    {
        $this->seed(SiteSettingsSeeder::class);
        $this->seed(HealthLibrarySeeder::class);

        $response = $this->get(route('health-library.show', 'thyroid-problems-signs-you-should-know'));
        $response->assertOk();
        $response->assertSeeText('Thyroid Problems: Signs You Should Know');
        $response->assertSeeText('min read');
        $response->assertSeeText('educational');
    }
}
