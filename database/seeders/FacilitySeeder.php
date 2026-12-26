<?php

namespace Database\Seeders;

use App\Data\PortalData;
use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    /**
     * Fasilitas praktik dan laboratorium kampus.
     */
    public function run(): void
    {
        foreach (PortalData::facilities() as $index => $facility) {
            Facility::query()->updateOrCreate(
                ['slug' => $facility['slug']],
                [
                    'name' => $facility['name'],
                    'category' => $facility['category'],
                    'short_description' => $facility['short_description'],
                    'description' => $facility['description'],
                    'image' => $facility['image'],
                    'icon' => $facility['icon'],
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}
