<?php

namespace Database\Seeders;

use App\Data\PortalData;
use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class AnnouncementSeeder extends Seeder
{
    /**
     * Tanggal terbit pengumuman contoh (format ISO).
     *
     * @var array<string, string>
     */
    private const PUBLISHED_DATES = [
        'penerimaan-mahasiswa-baru-jalur-prestasi-2027-2028' => '2026-12-24',
        'jadwal-registrasi-ulang-semester-genap-ta-2026-2027' => '2026-12-20',
        'pembukaan-beasiswa-unggulan-agribisnis-petani-muda' => '2026-12-15',
        'batas-akhir-pengajuan-proposal-penelitian-terapan-dosen' => '2026-12-10',
    ];

    /**
     * Pengumuman resmi kampus yang sudah terbit.
     */
    public function run(): void
    {
        $author = User::query()
            ->where('email', config('portal.admin.email'))
            ->first();

        foreach (PortalData::announcements() as $announcement) {
            Announcement::query()->updateOrCreate(
                ['slug' => $announcement['slug']],
                [
                    'user_id' => $author?->id,
                    'title' => $announcement['title'],
                    'category' => $announcement['category'],
                    'excerpt' => $announcement['excerpt'],
                    'body' => implode("\n\n", $announcement['body']),
                    'status' => Announcement::STATUS_PUBLISHED,
                    'published_at' => Carbon::parse(self::PUBLISHED_DATES[$announcement['slug']] ?? '2026-12-01')->startOfDay(),
                ]
            );
        }
    }
}
