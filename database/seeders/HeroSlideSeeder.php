<?php

namespace Database\Seeders;

use App\Data\PortalData;
use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    /**
     * Slide hero beranda. Slide dicocokkan berdasarkan judul agar idempoten.
     */
    public function run(): void
    {
        foreach (PortalData::heroSlides() as $index => $slide) {
            HeroSlide::query()->updateOrCreate(
                ['title' => $slide['title']],
                [
                    'badge' => $slide['badge'],
                    'description' => $slide['description'],
                    'image' => $slide['image'],
                    'primary_label' => $slide['primary_label'],
                    'primary_url' => route($slide['primary_route'], [], false),
                    'secondary_label' => $slide['secondary_label'],
                    'secondary_url' => route($slide['secondary_route'], [], false),
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}
