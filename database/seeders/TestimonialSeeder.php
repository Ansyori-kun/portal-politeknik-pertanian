<?php

namespace Database\Seeders;

use App\Data\PortalData;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Testimoni alumni dan mitra industri.
     */
    public function run(): void
    {
        foreach (PortalData::testimonials() as $index => $testimonial) {
            Testimonial::query()->updateOrCreate(
                [
                    'name' => $testimonial['name'],
                    'role' => $testimonial['role'],
                ],
                [
                    'quote' => $testimonial['quote'],
                    'initials' => $testimonial['initials'],
                    'image' => null,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}
