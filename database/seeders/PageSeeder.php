<?php

namespace Database\Seeders;

use App\Data\PortalData;
use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Halaman statis (Profil Kampus) beserta visi, misi, dan tonggak sejarah.
     */
    public function run(): void
    {
        $profile = PortalData::profile();

        Page::query()->updateOrCreate(
            ['slug' => 'profil'],
            [
                'title' => 'Profil Politeknik Pertanian Nusantara',
                'subtitle' => $profile['short_title'],
                'content' => implode("\n\n", $profile['history']),
                'image' => $profile['profile_image'],
                'meta' => [
                    'short_text' => $profile['short_text'],
                    'stats' => $profile['stats'],
                    'timeline' => $profile['timeline'],
                    'info' => $profile['info'],
                    'vision_label' => $profile['vision_label'],
                    'vision_title' => $profile['vision_title'],
                    'vision_description' => $profile['vision_description'],
                    'vision_long_description' => $profile['vision_long_description'],
                    'missions' => $profile['missions'],
                ],
            ]
        );
    }
}
