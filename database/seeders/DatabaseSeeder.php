<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed seluruh data awal Portal Politeknik Pertanian.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            PageSeeder::class,
            HeroSlideSeeder::class,
            StudyProgramSeeder::class,
            FacilitySeeder::class,
            PostSeeder::class,
            AnnouncementSeeder::class,
            TestimonialSeeder::class,
            SiteLinkSeeder::class,
            ProductSeeder::class,
        ]);
    }
}
