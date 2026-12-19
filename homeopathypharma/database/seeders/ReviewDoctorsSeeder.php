<?php

namespace Database\Seeders;

use App\Models\DoctorProfile;
use Illuminate\Database\Seeder;

class ReviewDoctorsSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = [
            [
                'full_name' => 'Dr. Prem',
                'slug' => 'dr-prem',
                'designation' => 'Consulting Homeopath',
                'specializations' => ['General homeopathy', 'Chronic care'],
            ],
            [
                'full_name' => 'Dr. Mukesh',
                'slug' => 'dr-mukesh',
                'designation' => 'Consulting Homeopath',
                'specializations' => ['General homeopathy', 'Women’s health'],
            ],
            [
                'full_name' => 'Dr. Surekha',
                'slug' => 'dr-surekha',
                'designation' => 'Consulting Homeopath',
                'specializations' => ['General homeopathy', 'Paediatric care'],
            ],
        ];

        foreach ($doctors as $index => $item) {
            DoctorProfile::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'full_name' => $item['full_name'],
                    'designation' => $item['designation'],
                    'registration_number' => null,
                    'years_experience' => 10 + $index,
                    'languages' => ['English', 'Hindi'],
                    'specializations' => $item['specializations'],
                    'expertise_summary' => 'Patient-centred homeopathic consultations.',
                    'consultation_modes' => ['online'],
                    'fee_paise' => 99900,
                    'city' => 'India',
                    'locality' => null,
                    'bio' => "Online consultations are held on Google Meet. Update registration number and photo in Admin → Doctors.\n\nPatient experiences shared on this site are individual stories and are not evidence of treatment effectiveness.",
                    'verification_status' => 'verified',
                    'verified_at' => now(),
                    'status' => 'published',
                    'show_on_homepage' => false,
                    'homepage_sort_order' => 20 + $index,
                    'team_schedules_meet' => true,
                    'published_at' => now(),
                ]
            );
        }
    }
}
