<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Phase 1: verified business settings + homepage shell only.
        // Do not seed invented products, doctors, founders, reviews, or emails.
        $this->call([
            SiteSettingsSeeder::class,
            HomepageSectionSeeder::class,
            ContentPageSeeder::class,
            AdminUserSeeder::class,
            PolicyPageSeeder::class,
            HomepageContentSeeder::class,
            HomepageCatalogueSeeder::class,
            HealthConditionSeeder::class,
            MythVsFactSeeder::class,
            FaqSeeder::class,
            HealthLibrarySeeder::class,
            ReviewDoctorsSeeder::class,
            CustomerReviewsFromTestimonialsSeeder::class,
        ]);
    }
}
