<?php

namespace Database\Seeders;

use App\Data\PortalData;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class PostSeeder extends Seeder
{
    /**
     * Tanggal terbit berita contoh (format ISO).
     *
     * @var array<string, string>
     */
    private const PUBLISHED_DATES = [
        'panen-raya-padi-varietas-unggul-kenaikan-produktivitas-18-persen' => '2026-12-22',
        'kerja-sama-magang-industri-dengan-14-perusahaan-perkebunan-nasional' => '2026-12-18',
        'tim-agribisnis-poltani-raih-juara-1-inovasi-pangan-nasional' => '2026-12-12',
        'mahasiswa-teknologi-perbenihan-produksi-10-ribu-bibit-kentang-bebas-virus' => '2026-12-08',
        'workshop-drone-multispektral-untuk-kelompok-tani-mitra-bogor' => '2026-12-03',
        'riset-pengemasan-sorgum-karya-dosen-dan-mahasiswa-terbit-di-jurnal-nasional' => '2026-11-28',
    ];

    /**
     * Berita kampus yang sudah terbit.
     */
    public function run(): void
    {
        $author = User::query()
            ->where('email', config('portal.admin.email'))
            ->first();

        foreach (PortalData::news() as $post) {
            Post::query()->updateOrCreate(
                ['slug' => $post['slug']],
                [
                    'user_id' => $author?->id,
                    'title' => $post['title'],
                    'category' => $post['category'],
                    'excerpt' => $post['excerpt'],
                    'body' => implode("\n\n", $post['body']),
                    'image' => $post['image'],
                    'status' => Post::STATUS_PUBLISHED,
                    'published_at' => Carbon::parse(self::PUBLISHED_DATES[$post['slug']] ?? '2026-12-01')->startOfDay(),
                ]
            );
        }
    }
}
