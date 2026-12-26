<?php

namespace Database\Seeders;

use App\Data\PortalData;
use App\Models\SiteLink;
use Illuminate\Database\Seeder;

class SiteLinkSeeder extends Seeder
{
    /**
     * Tautan navigasi dan kontak resmi yang tampil di navbar serta footer.
     */
    public function run(): void
    {
        $campus = PortalData::campus();

        $links = [
            ['type' => SiteLink::TYPE_NAVIGATION, 'label' => 'Beranda', 'url' => route('home', [], false), 'icon' => null],
            ['type' => SiteLink::TYPE_NAVIGATION, 'label' => 'Profil Kampus', 'url' => route('profile', [], false), 'icon' => null],
            ['type' => SiteLink::TYPE_NAVIGATION, 'label' => 'Program Studi', 'url' => route('study-programs', [], false), 'icon' => null],
            ['type' => SiteLink::TYPE_NAVIGATION, 'label' => 'Fasilitas', 'url' => route('facilities', [], false), 'icon' => null],
            ['type' => SiteLink::TYPE_NAVIGATION, 'label' => 'Berita', 'url' => route('news.index', [], false), 'icon' => null],
            ['type' => SiteLink::TYPE_NAVIGATION, 'label' => 'Pengumuman', 'url' => route('announcements.index', [], false), 'icon' => null],
            ['type' => SiteLink::TYPE_NAVIGATION, 'label' => 'Katalog Produk', 'url' => route('products.index', [], false), 'icon' => null],
            ['type' => SiteLink::TYPE_CONTACT, 'label' => 'Email Resmi', 'url' => 'mailto:'.$campus['email'], 'icon' => 'mail'],
            ['type' => SiteLink::TYPE_CONTACT, 'label' => 'Telepon Kampus', 'url' => 'tel:'.preg_replace('/[^0-9+]/', '', $campus['phone']), 'icon' => 'call'],
            ['type' => SiteLink::TYPE_CONTACT, 'label' => 'Alamat Kampus', 'url' => $campus['address'], 'icon' => 'location_on'],
        ];

        foreach ($links as $index => $link) {
            SiteLink::query()->updateOrCreate(
                ['type' => $link['type'], 'label' => $link['label']],
                [
                    'url' => $link['url'],
                    'icon' => $link['icon'],
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}
