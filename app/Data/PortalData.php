<?php

namespace App\Data;

/**
 * Data contoh halaman publik Portal Politeknik Pertanian Nusantara.
 *
 * Sumber: docs/PRD.md dan design/DESIGN.md. Belum terhubung ke database.
 */
final class PortalData
{
    public static function campus(): array
    {
        return [
            'name' => 'Politeknik Pertanian Nusantara',
            'short_name' => 'Poltani Nusantara',
            'brand_top' => 'Politeknik Pertanian',
            'brand_bottom' => 'Nusantara',
            'tagline' => 'Pendidikan Vokasi Pertanian & Agribisnis',
            'address' => 'Jl. Raya Agropolitan No. 45, Kabupaten Bogor, Jawa Barat 16680, Indonesia.',
            'address_short' => 'Jl. Raya Agropolitan No. 45, Kabupaten Bogor, Jawa Barat 16680, Indonesia.',
            'email' => 'humas@poltani-nusantara.ac.id',
            'unit_email' => 'unitusaha@poltani-nusantara.ac.id',
            'phone' => '(0251) 842-1900',
            'hours' => 'Senin–Jumat, 08.00–16.00 WIB',
            'director_name' => 'Prof. Dr. Ir. Hendrawan Kusuma, M.P.',
            'director_short_name' => 'Prof. Dr. Ir. Hendrawan Kusuma',
            'director_title' => 'Direktur Politeknik Pertanian Nusantara',
            'director_image' => 'images/direktur_portrait.jpg',
            'director_quote' => 'Selamat datang di portal resmi Politeknik Pertanian Nusantara. Kami berkomitmen menghadirkan pendidikan vokasi pertanian yang aplikatif, berorientasi pada teknologi presisi, dan berdampak langsung bagi kesejahteraan petani serta industri agribisnis Indonesia.',
        ];
    }

    public static function heroSlides(): array
    {
        return [
            [
                'badge' => 'Pendidikan Vokasi Pertanian Terakreditasi Unggul',
                'title' => 'Mencetak Ahli Pertanian Modern, Tangguh, dan Berkelanjutan',
                'description' => 'Politeknik Pertanian Nusantara memadukan praktik lapangan intensif, riset teknologi agribisnis, dan unit usaha pangan kampus untuk menyiapkan lulusan siap kerja.',
                'image' => 'images/hero_pertanian.jpg',
                'image_alt' => 'Lahan pertanian terasering dan rumah kaca modern Politeknik Pertanian Nusantara',
                'primary_label' => 'Eksplorasi Program Studi',
                'primary_route' => 'study-programs',
                'secondary_label' => 'Katalog Produk Kampus',
                'secondary_route' => 'products.index',
            ],
            [
                'badge' => 'Smart Farming & Agritech',
                'title' => 'Riset Terapan untuk Kemandirian Pangan Kampus',
                'description' => 'Smart Greenhouse, laboratorium kultur jaringan, dan kebun percobaan 45 hektar menjadi ruang belajar nyata bagi mahasiswa vokasi pertanian.',
                'image' => 'images/fasilitas_greenhouse.jpg',
                'image_alt' => 'Smart Greenhouse hidroponik Politeknik Pertanian Nusantara',
                'primary_label' => 'Jelajahi Fasilitas Kampus',
                'primary_route' => 'facilities',
                'secondary_label' => 'Profil Kampus',
                'secondary_route' => 'profile',
            ],
            [
                'badge' => 'Unit Usaha Kampus',
                'title' => 'Produk Unggulan dari Kebun ke Meja Makan',
                'description' => 'Beras organik, kopi arabika dataran tinggi, madu hutan murni, hingga sayuran hidroponik segar dibudidayakan dan diolah langsung oleh mahasiswa bersama dosen.',
                'image' => 'images/produk_madu.jpg',
                'image_alt' => 'Madu Hutan Murni Multiflora produksi Unit Usaha Kampus',
                'primary_label' => 'Lihat Katalog Produk',
                'primary_route' => 'products.index',
                'secondary_label' => 'Baca Berita Kampus',
                'secondary_route' => 'news.index',
            ],
        ];
    }

    public static function profile(): array
    {
        return [
            'short_title' => 'Sejak 1987 Mengabdi untuk Pertanian',
            'short_text' => 'Berdiri di kawasan agropolitan dataran tinggi, Politeknik Pertanian Nusantara menggabungkan 70% kurikulum praktik lapangan dengan riset terapan dan inkubasi bisnis pertanian.',
            'stats' => [
                ['value' => '12', 'label' => 'Program Studi D3 & D4'],
                ['value' => '45 Ha', 'label' => 'Lahan Praktikum Terpadu'],
                ['value' => '94%', 'label' => 'Lulusan Terserap Industri'],
            ],
            'history' => [
                'Didirikan pada 14 Agustus 1987 di kawasan agropolitan dataran tinggi Bogor, institusi ini bermula sebagai akademi pelatihan tenaga teknis perkebunan dan tanaman pangan untuk mendukung swasembada beras nasional.',
                'Pada tahun 2004, status kelembagaan resmi meningkat menjadi Politeknik Pertanian Nusantara dengan mandat menyelenggarakan program Diploma III (D3) dan Sarjana Terapan (D4). Hingga kini, lebih dari 14.000 alumni telah berkarya di perusahaan agribisnis nasional, balai penelitian, dan wirausaha pertanian modern.',
            ],
            'timeline' => [
                [
                    'year' => '1987',
                    'title' => 'Pendirian Kampus',
                    'description' => 'Pembukaan 2 program studi awal di lahan percobaan 15 hektar.',
                ],
                [
                    'year' => '2004',
                    'title' => 'Transformasi Politeknik',
                    'description' => 'Penambahan program Sarjana Terapan (D4) dan unit usaha tani.',
                ],
                [
                    'year' => '2024',
                    'title' => 'Akreditasi Unggul',
                    'description' => 'Meraih peringkat Unggul BAN-PT dan sertifikasi Smart Farming.',
                ],
            ],
            'info' => [
                ['label' => 'Status', 'value' => 'Perguruan Tinggi Vokasi'],
                ['label' => 'Akreditasi', 'value' => 'Unggul (BAN-PT)', 'highlight' => true],
                ['label' => 'Jumlah Jurusan', 'value' => '4 Jurusan / 12 Prodi'],
                ['label' => 'Luas Kampus', 'value' => '45 Hektar Terpadu'],
                ['label' => 'Direktur', 'value' => 'Prof. Dr. Ir. Hendrawan Kusuma'],
            ],
            'vision_label' => 'Visi Institusi',
            'vision_title' => 'Menjadi Politeknik Pertanian Unggul Berdaya Saing Global pada Tahun 2035',
            'vision_description' => 'Berlandaskan inovasi teknologi pertanian berkelanjutan, kewirausahaan agribisnis, dan kearifan lokal Nusantara.',
            'vision_long_description' => 'Mengintegrasikan ilmu terapan agronomi, teknologi digital pertanian, dan kewirausahaan pangan berkelanjutan.',
            'missions' => [
                'Menyelenggarakan pendidikan vokasi pertanian berbasis industri 4.0 dan praktik lapang terukur.',
                'Mengembangkan riset terapan komoditas pangan, perkebunan, dan teknologi pascapanen.',
                'Memberdayakan unit usaha kampus sebagai wahana pembelajaran wirausaha mahasiswa.',
                'Memperluas kemitraan strategis dengan kelompok tani, pemerintah, dan industri agribisnis.',
            ],
            'profile_image' => 'images/hero_pertanian.jpg',
        ];
    }

    public static function testimonials(): array
    {
        return [
            [
                'initials' => 'RA',
                'name' => 'Rizky Adi Pratama, S.Tr.P.',
                'role' => 'Alumni D4 Pengelolaan Perkebunan 2023 • PT Agro Nusantara',
                'quote' => 'Pengalaman mengelola lahan percobaan dan unit usaha kampus membuat saya terbiasa mengambil keputusan agronomi di lapangan. Saat lulus, saya langsung dipercaya menjadi Estate Manager.',
                'avatar' => 'primary',
            ],
            [
                'initials' => 'SW',
                'name' => 'Siti Wulandari',
                'role' => 'Kepala Divisi Riset & Mutu • Koperasi Hortikultura Sejahtera',
                'quote' => 'Lulusan Politeknik Pertanian Nusantara memiliki etos kerja lapangan yang kuat dan melek teknologi irigasi cerdas. Mereka mampu beradaptasi cepat dengan standar mutu ekspor perusahaan kami.',
                'avatar' => 'secondary',
            ],
        ];
    }

    public static function studyPrograms(): array
    {
        return [
            [
                'slug' => 'teknologi-produksi-tanaman-pangan',
                'name' => 'Teknologi Produksi Tanaman Pangan',
                'level' => 'D3',
                'accreditation' => 'Unggul',
                'duration' => '6 Semester',
                'icon' => 'grass',
                'image' => 'images/prodi_pangan.jpg',
                'image_alt' => 'Mahasiswa di lahan budidaya tanaman pangan',
                'description' => 'Mempelajari teknik budidaya padi, jagung, kedelai, pemuliaan benih unggul, serta pengendalian hama terpadu berbasis ekosistem.',
            ],
            [
                'slug' => 'pengelolaan-perkebunan',
                'name' => 'Pengelolaan Perkebunan',
                'level' => 'D4',
                'accreditation' => 'Unggul',
                'duration' => '8 Semester',
                'icon' => 'forest',
                'image' => 'images/prodi_perkebunan.jpg',
                'image_alt' => 'Perkebunan kopi dataran tinggi dengan buah kopi merah',
                'description' => 'Menyiapkan manajer kebun profesional untuk komoditas kopi, kakao, teh, dan kelapa sawit berstandar sertifikasi berkelanjutan.',
            ],
            [
                'slug' => 'agribisnis-pangan',
                'name' => 'Agribisnis Pangan',
                'level' => 'D4',
                'accreditation' => 'Baik Sekali',
                'duration' => '8 Semester',
                'icon' => 'storefront',
                'image' => 'images/prodi_agribisnis.jpg',
                'image_alt' => 'Hasil panen sayuran segar di pusat agribisnis kampus',
                'description' => 'Fokus pada manajemen rantai pasok, pembiayaan mikro tani, pemasaran digital komoditas, dan pengembangan usaha tani modern.',
            ],
            [
                'slug' => 'budidaya-tanaman-hortikultura',
                'name' => 'Budidaya Tanaman Hortikultura',
                'level' => 'D3',
                'accreditation' => 'Unggul',
                'duration' => '6 Semester',
                'icon' => 'potted_plant',
                'image' => 'images/fasilitas_greenhouse.jpg',
                'image_alt' => 'Rumah kaca hidroponik untuk program studi hortikultura',
                'description' => 'Menguasai budidaya sayuran, buah tropis, dan tanaman hias dengan sistem hidroponik, aeroponik, dan rumah kaca cerdas.',
            ],
            [
                'slug' => 'teknologi-perbenihan',
                'name' => 'Teknologi Perbenihan',
                'level' => 'D4',
                'accreditation' => 'Baik Sekali',
                'duration' => '8 Semester',
                'icon' => 'biotech',
                'image' => 'images/fasilitas_lab.jpg',
                'image_alt' => 'Laboratorium kultur jaringan untuk teknologi benih',
                'description' => 'Mendalami kultur jaringan tanaman, uji viabilitas benih, sertifikasi mutu genetik, dan produksi bibit unggul bebas penyakit.',
            ],
            [
                'slug' => 'mekanisasi-dan-teknik-pertanian',
                'name' => 'Mekanisasi & Teknik Pertanian',
                'level' => 'D3',
                'accreditation' => 'Baik Sekali',
                'duration' => '6 Semester',
                'icon' => 'precision_manufacturing',
                'image' => 'images/fasilitas_alsintan.jpg',
                'image_alt' => 'Traktor dan drone pertanian di bengkel mekanisasi',
                'description' => 'Mempelajari pengoperasian dan perawatan alat mesin pertanian, irigasi otomatis, serta pemetaan lahan menggunakan drone.',
            ],
        ];
    }

    public static function facilities(): array
    {
        return [
            [
                'slug' => 'smart-greenhouse-hidroponik',
                'name' => 'Smart Greenhouse Hidroponik',
                'category' => 'Hortikultura Presisi',
                'icon' => 'potted_plant',
                'image' => 'images/fasilitas_greenhouse.jpg',
                'image_alt' => 'Smart Greenhouse Hidroponik Politeknik Pertanian Nusantara',
                'short_description' => 'Kontrol suhu & nutrisi hidroponik otomatis.',
                'description' => 'Rumah kaca seluas 2.400 m² yang dilengkapi sensor suhu, kelembaban udara, dan sistem fertigasi otomatis untuk budidaya sayuran daun serta tomat ceri berkualitas ekspor.',
            ],
            [
                'slug' => 'laboratorium-kultur-jaringan',
                'name' => 'Laboratorium Kultur Jaringan',
                'category' => 'Bioteknologi Tanaman',
                'icon' => 'science',
                'image' => 'images/fasilitas_lab.jpg',
                'image_alt' => 'Laboratorium Kultur Jaringan dan Bioteknologi',
                'short_description' => 'Perbanyakan bibit unggul bebas penyakit.',
                'description' => 'Fasilitas steril dengan laminar air flow, ruang inkubasi pencahayaan terkendali, dan alat uji DNA tanaman untuk perbanyakan bibit pisang, anggrek, serta kentang bebas virus.',
            ],
            [
                'slug' => 'workshop-alsintan-smart-farming',
                'name' => 'Workshop Alsintan & Smart Farming',
                'category' => 'Mekanisasi & Drone',
                'icon' => 'precision_manufacturing',
                'image' => 'images/fasilitas_alsintan.jpg',
                'image_alt' => 'Bengkel Alat dan Mesin Pertanian (Alsintan)',
                'short_description' => 'Traktor, drone semprot, dan mesin panen.',
                'description' => 'Bengkel praktik alat mesin pertanian meliputi traktor roda empat, combine harvester, serta armada drone multispektral untuk pemupukan dan pemetaan kesehatan tanaman.',
            ],
            [
                'slug' => 'kebun-percobaan-terpadu',
                'name' => 'Kebun Percobaan Terpadu 45 Hektar',
                'category' => 'Praktik Lapangan',
                'icon' => 'agriculture',
                'image' => 'images/hero_pertanian.jpg',
                'image_alt' => 'Lahan Percobaan Terpadu 45 Hektar',
                'short_description' => 'Sawah, kebun kopi, dan blok kakao.',
                'description' => 'Lahan sawah irigasi teknis, kebun kopi arabika, blok percontohan kakao, dan unit peternakan terintegrasi untuk praktik agronomi harian mahasiswa.',
            ],
        ];
    }

    public static function news(): array
    {
        return [
            [
                'slug' => 'panen-raya-padi-varietas-unggul-kenaikan-produktivitas-18-persen',
                'title' => 'Panen Raya Padi Varietas Unggul Capai Kenaikan Produktivitas 18%',
                'category' => 'Riset & Panen',
                'date' => '22 Desember 2026',
                'date_short' => '22 Des 2026',
                'author' => 'Humas Poltani Nusantara',
                'image' => 'images/berita_panen.jpg',
                'image_alt' => 'Mahasiswa dan dosen saat panen raya padi varietas unggul',
                'excerpt' => 'Tim dosen dan mahasiswa berhasil menguji sistem irigasi tetes berbasis sensor kelembaban tanah di lahan seluas 5 hektar.',
                'body' => [
                    'Tim dosen dan mahasiswa Program Studi Teknologi Produksi Tanaman Pangan berhasil mencatatkan rata-rata produksi 8,4 ton gabah kering panen per hektar pada musim tanam akhir tahun 2026.',
                    'Keberhasilan ini didukung oleh penerapan sistem irigasi tetes berselang dan pemupukan berimbang berbasis sensor kelembaban tanah yang dirakit di Workshop Alsintan kampus. Hasil panen perdana kemudian diproses menjadi Beras Organik Pandan Wangi di unit usaha kampus.',
                    'Direktur Politeknik Pertanian Nusantara menyampaikan bahwa teknologi tepat guna ini akan segera didiseminasikan kepada 12 kelompok tani mitra di wilayah Bogor dan Cianjur pada kuartal pertama 2027.',
                ],
            ],
            [
                'slug' => 'kerja-sama-magang-industri-dengan-14-perusahaan-perkebunan-nasional',
                'title' => 'Kerja Sama Magang Industri dengan 14 Perusahaan Perkebunan Nasional',
                'category' => 'Kemitraan',
                'date' => '18 Desember 2026',
                'date_short' => '18 Des 2026',
                'author' => 'Humas Poltani Nusantara',
                'image' => 'images/fasilitas_alsintan.jpg',
                'image_alt' => 'Praktik mekanisasi pertanian di Workshop Alsintan kampus',
                'excerpt' => 'Mahasiswa semester akhir memperoleh penempatan praktik industri bersertifikat di sektor kelapa sawit, kopi, dan hortikultura ekspor.',
                'body' => [
                    'Politeknik Pertanian Nusantara menandatangani perjanjian kerja sama dengan 14 perusahaan perkebunan dan agribisnis nasional untuk program magang industri mahasiswa semester akhir.',
                    'Penempatan praktik industri bersertifikat mencakup sektor kelapa sawit, kopi, hortikultura ekspor, dan pengolahan hasil pertanian. Setiap mahasiswa akan didampingi pembimbing lapangan dari perusahaan serta dosen pembimbing kampus.',
                    'Program magang ini merupakan bagian dari komitmen kampus untuk memastikan 94% lulusan terserap industri dalam waktu enam bulan setelah kelulusan.',
                ],
            ],
            [
                'slug' => 'tim-agribisnis-poltani-raih-juara-1-inovasi-pangan-nasional',
                'title' => 'Tim Agribisnis Poltani Raih Juara 1 Inovasi Pangan Nasional',
                'category' => 'Prestasi',
                'date' => '12 Desember 2026',
                'date_short' => '12 Des 2026',
                'author' => 'Humas Poltani Nusantara',
                'image' => 'images/prodi_agribisnis.jpg',
                'image_alt' => 'Hasil panen sayuran segar di pusat agribisnis kampus',
                'excerpt' => 'Inovasi pengemasan tepung sorgum kaya serat berhasil mengungguli 60 tim perguruan tinggi vokasi se-Indonesia.',
                'body' => [
                    'Tim mahasiswa Program Studi Agribisnis Pangan berhasil meraih Juara 1 Kompetisi Inovasi Pangan Nasional 2026 yang diikuti 60 tim dari perguruan tinggi vokasi se-Indonesia.',
                    'Karya yang dilombakan adalah pengemasan tepung sorgum kaya serat dengan label pintar yang menampilkan informasi nilai gizi, asal kebun, dan panduan penyajian. Inovasi ini dikembangkan bersama Unit Usaha Kampus.',
                    'Kepala Program Studi Agribisnis Pangan menyebut capaian ini sebagai bukti pembelajaran berbasis proyek yang menghubungkan riset pangan, pemasaran digital, dan kebutuhan mitra kuliner.',
                ],
            ],
            [
                'slug' => 'mahasiswa-teknologi-perbenihan-produksi-10-ribu-bibit-kentang-bebas-virus',
                'title' => 'Mahasiswa Teknologi Perbenihan Produksi 10.000 Bibit Kentang Bebas Virus',
                'category' => 'Riset & Panen',
                'date' => '8 Desember 2026',
                'date_short' => '8 Des 2026',
                'author' => 'Humas Poltani Nusantara',
                'image' => 'images/fasilitas_lab.jpg',
                'image_alt' => 'Laboratorium kultur jaringan untuk teknologi benih',
                'excerpt' => 'Kultur jaringan di Laboratorium Bioteknologi menghasilkan bibit kentang unggul yang siap didistribusikan ke petani mitra.',
                'body' => [
                    'Mahasiswa Program Studi Teknologi Perbenihan berhasil memproduksi 10.000 bibit kentang bebas virus melalui teknik kultur jaringan di Laboratorium Bioteknologi kampus.',
                    'Bibit tersebut telah melewati uji viabilitas dan uji genetik di laboratorium sebelum ditumbuhkan di rumah kaca adaptasi. Sebanyak 4.000 bibit akan disalurkan kepada kelompok tani mitra di dataran tinggi Bogor.',
                    'Kegiatan ini menjadi bagian dari praktik mata kuliah produksi bibit unggul yang menekankan penguasaan standar sertifikasi benih nasional.',
                ],
            ],
            [
                'slug' => 'workshop-drone-multispektral-untuk-kelompok-tani-mitra-bogor',
                'title' => 'Workshop Drone Multispektral untuk Kelompok Tani Mitra Bogor',
                'category' => 'Kemitraan',
                'date' => '3 Desember 2026',
                'date_short' => '3 Des 2026',
                'author' => 'Humas Poltani Nusantara',
                'image' => 'images/fasilitas_alsintan.jpg',
                'image_alt' => 'Armada drone pertanian di Workshop Alsintan',
                'excerpt' => 'Petani mitra belajar memetakan kesehatan tanaman dan kebutuhan pupuk menggunakan drone multispektral.',
                'body' => [
                    'Workshop Alsintan & Smart Farming kampus menggelar pelatihan penggunaan drone multispektral bagi 30 anggota kelompok tani mitra di Kabupaten Bogor.',
                    'Peserta diajak mempraktikkan pemetaan lahan, membaca indeks vegetasi, dan menentukan dosis pemupukan berdasarkan hasil citra drone. Pelatihan dipandu dosen serta mahasiswa Program Studi Mekanisasi & Teknik Pertanian.',
                    'Kelompok tani mitra berencana menjadikan pemetaan drone sebagai layanan rutin untuk memantau kesehatan tanaman padi dan hortikultura di lahan anggota.',
                ],
            ],
            [
                'slug' => 'riset-pengemasan-sorgum-karya-dosen-dan-mahasiswa-terbit-di-jurnal-nasional',
                'title' => 'Riset Pengemasan Sorgum Karya Dosen dan Mahasiswa Terbit di Jurnal Nasional',
                'category' => 'Prestasi',
                'date' => '28 November 2026',
                'date_short' => '28 Nov 2026',
                'author' => 'Humas Poltani Nusantara',
                'image' => 'images/produk_beras.jpg',
                'image_alt' => 'Produk olahan pangan kemasan dari Unit Usaha Kampus',
                'excerpt' => 'Penelitian tentang kemasan aktif ramah lingkungan untuk produk sorgum memperoleh pengakuan di jurnal riset pangan nasional.',
                'body' => [
                    'Tim peneliti dosen dan mahasiswa Politeknik Pertanian Nusantara menerbitkan hasil riset pengemasan aktif ramah lingkungan untuk produk olahan sorgum di jurnal riset pangan nasional terakreditasi.',
                    'Riset ini menunjukkan bahwa lapisan penyerap oksigen berbahan dasar pati dapat memperpanjang umur simpan tepung sorgum hingga dua kali lipat tanpa bahan pengawet sintetis.',
                    'Hasil penelitian telah diterapkan pada lini pengemasan Unit Usaha Kampus dan akan diusulkan sebagai model kemasan bagi usaha mikro pangan di wilayah sekitar kampus.',
                ],
            ],
        ];
    }

    public static function newsCategories(): array
    {
        return ['Semua', 'Riset & Panen', 'Kemitraan', 'Prestasi'];
    }

    public static function announcements(): array
    {
        return [
            [
                'slug' => 'penerimaan-mahasiswa-baru-jalur-prestasi-2027-2028',
                'title' => 'Penerimaan Mahasiswa Baru Jalur Prestasi 2027/2028',
                'category' => 'Akademik',
                'date' => '24 Desember 2026',
                'date_short' => '24 Des 2026',
                'is_new' => true,
                'excerpt' => 'Pendaftaran jalur prestasi akademik dan non-akademik dibuka hingga 28 Februari 2027 melalui portal penerimaan mahasiswa baru.',
                'body' => [
                    'Politeknik Pertanian Nusantara membuka Penerimaan Mahasiswa Baru (PMB) Jalur Prestasi untuk tahun akademik 2027/2028. Jalur ini terbuka bagi lulusan SMA/SMK/MA sederajat yang memiliki prestasi akademik maupun non-akademik.',
                    'Pendaftaran dibuka hingga 28 Februari 2027 melalui portal PMB. Calon mahasiswa diminta menyiapkan rapor semester 1–5, sertifikat prestasi, dan dokumen identitas. Seleksi dilakukan berdasarkan penilaian dokumen serta wawancara minat dan bakat.',
                    'Informasi lengkap mengenai program studi, persyaratan, dan jadwal seleksi dapat diperoleh melalui bagian akademik kampus pada hari kerja pukul 08.00–16.00 WIB.',
                ],
            ],
            [
                'slug' => 'jadwal-registrasi-ulang-semester-genap-ta-2026-2027',
                'title' => 'Jadwal Registrasi Ulang Semester Genap TA 2026/2027',
                'category' => 'Akademik',
                'date' => '20 Desember 2026',
                'date_short' => '20 Des 2026',
                'is_new' => false,
                'excerpt' => 'Registrasi ulang mahasiswa aktif dilaksanakan 5–16 Januari 2027 secara daring melalui akun akademik masing-masing.',
                'body' => [
                    'Registrasi ulang Semester Genap Tahun Akademik 2026/2027 dilaksanakan pada 5–16 Januari 2027 secara daring melalui akun akademik mahasiswa.',
                    'Mahasiswa wajib melakukan pengisian rencana studi dan menyelesaikan kewajiban administrasi sebelum batas akhir. Keterlambatan registrasi akan menyebabkan status akademik ditangguhkan untuk semester berjalan.',
                    'Kendala teknis dapat dikonsultasikan ke helpdesk akademik di Gedung Administrasi lantai 1 pada hari kerja pukul 08.00–16.00 WIB.',
                ],
            ],
            [
                'slug' => 'pembukaan-beasiswa-unggulan-agribisnis-petani-muda',
                'title' => 'Pembukaan Beasiswa Unggulan Agribisnis & Petani Muda',
                'category' => 'Beasiswa',
                'date' => '15 Desember 2026',
                'date_short' => '15 Des 2026',
                'is_new' => false,
                'excerpt' => 'Program beasiswa bagi mahasiswa berprestasi dan putra-putri petani mencakup pembebasan biaya kuliah serta bantuan biaya praktik.',
                'body' => [
                    'Yayasan Pendidikan Politeknik Pertanian Nusantara membuka pendaftaran Beasiswa Unggulan Agribisnis & Petani Muda untuk mahasiswa semester 2 hingga 6.',
                    'Beasiswa mencakup pembebasan biaya kuliah selama satu tahun akademik serta bantuan biaya praktik lapangan. Prioritas diberikan kepada mahasiswa berprestasi, aktif dalam kegiatan kemahasiswaan, dan putra-putri keluarga petani.',
                    'Berkas pendaftaran dapat dikirimkan ke bagian kemahasiswaan paling lambat 30 Januari 2027.',
                ],
            ],
            [
                'slug' => 'batas-akhir-pengajuan-proposal-penelitian-terapan-dosen',
                'title' => 'Batas Akhir Pengajuan Proposal Penelitian Terapan Dosen',
                'category' => 'Penelitian',
                'date' => '10 Desember 2026',
                'date_short' => '10 Des 2026',
                'is_new' => false,
                'excerpt' => 'Dosen tetap dapat mengajukan proposal penelitian terapan hingga 20 Januari 2027 sesuai format panduan LPPM.',
                'body' => [
                    'Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM) mengingatkan batas akhir pengajuan proposal penelitian terapan dosen untuk skema pendanaan tahun 2027.',
                    'Proposal dikumpulkan paling lambat 20 Januari 2027 melalui sekretariat LPPM. Setiap pengusul wajib melampirkan ringkasan anggaran, jadwal kegiatan, dan surat pernyataan kesediaan mitra bila melibatkan kelompok tani atau industri.',
                    'Seleksi proposal dilakukan oleh tim reviewer internal dan hasilnya diumumkan pada pertengahan Februari 2027.',
                ],
            ],
        ];
    }

    public static function products(): array
    {
        return [
            [
                'id' => 1,
                'slug' => 'beras-organik-pandan-wangi',
                'name' => 'Beras Organik Pandan Wangi',
                'category' => 'Tanaman Pangan',
                'description' => 'Beras varietas unggulan bebas pestisida dengan aroma pandan alami dari lahan sawah percobaan kampus.',
                'long_description' => [
                    'Beras Organik Pandan Wangi dipanen dari lahan sawah percobaan Politeknik Pertanian Nusantara yang menerapkan sistem budidaya ramah lingkungan tanpa pestisida sintetis. Setiap butir beras digiling segar dengan tingkat patahan rendah sehingga menghasilkan nasi yang pulen dan beraroma pandan alami.',
                    'Cocok untuk konsumsi keluarga maupun pasokan mitra kuliner kampus. Pembelian dapat dilakukan langsung di Gerai Unit Usaha Kampus atau melalui pemesanan resmi.',
                ],
                'price' => 85000,
                'stock' => 48,
                'unit' => '5 kg',
                'unit_label' => 'Kemasan Vakum 5 kg',
                'stock_label' => '48 Kemasan',
                'unit_production' => 'Prodi Tanaman Pangan',
                'certification' => 'Organik & Bebas Residu',
                'image' => 'images/produk_beras.jpg',
                'image_alt' => 'Beras Organik Pandan Wangi kemasan 5 kg',
                'status' => 'Tersedia',
            ],
            [
                'id' => 2,
                'slug' => 'kopi-arabika-dataran-tinggi',
                'name' => 'Kopi Arabika Dataran Tinggi',
                'category' => 'Perkebunan',
                'description' => 'Biji kopi arabika petik merah sangrai medium dari kebun pendidikan dataran tinggi Jawa Barat.',
                'long_description' => [
                    'Kopi Arabika Dataran Tinggi ditanam di kebun pendidikan kampus pada ketinggian 1.400 mdpl dengan naungan pohon pelindung alami. Ceri kopi dipetik merah secara selektif, diproses secara honey, lalu disangrai medium untuk menjaga keseimbangan rasa asam, manis, dan aroma rempah.',
                    'Cocok diseduh sebagai kopi tubruk maupun espresso untuk konsumsi keluarga dan pasokan kedai mitra kampus. Setiap kemasan menggunakan katup satu arah agar kesegaran biji tetap terjaga.',
                ],
                'price' => 65000,
                'stock' => 32,
                'unit' => '250 gr',
                'unit_label' => 'Kemasan Vakum 250 gr',
                'stock_label' => '32 Kemasan',
                'unit_production' => 'Unit Usaha Kampus',
                'certification' => 'Petik Merah & SNI',
                'image' => 'images/produk_kopi.jpg',
                'image_alt' => 'Kopi Arabika Dataran Tinggi kemasan 250 gram',
                'status' => 'Tersedia',
            ],
            [
                'id' => 3,
                'slug' => 'madu-hutan-murni-multiflora',
                'name' => 'Madu Hutan Murni Multiflora',
                'category' => 'Hasil Olahan',
                'description' => 'Madu mentah murni hasil budidaya lebah tanpa pemanasan yang menjaga enzim dan nutrisi alami.',
                'long_description' => [
                    'Madu Hutan Murni Multiflora dipanen dari budidaya lebah madu binaan Unit Agribisnis Kampus yang ditempatkan di sekitar kebun kopi dan hortikultura. Madu diambil secara berkala dan disaring higienis tanpa pemanasan agar enzim serta nutrisi alaminya tetap terjaga.',
                    'Tekstur madu pekat dengan aroma bunga hutan yang khas. Cocok dinikmati langsung, dicampur minuman hangat, atau dijadikan bahan baku produk pangan olahan.',
                ],
                'price' => 110000,
                'stock' => 19,
                'unit' => '500 ml',
                'unit_label' => 'Botol Kaca 500 ml',
                'stock_label' => '19 Botol',
                'unit_production' => 'Unit Usaha Kampus',
                'certification' => 'Murni Tanpa Pemanasan',
                'image' => 'images/produk_madu.jpg',
                'image_alt' => 'Madu Hutan Murni Multiflora kemasan botol kaca 500 ml',
                'status' => 'Tersedia',
            ],
            [
                'id' => 4,
                'slug' => 'pupuk-organik-vermikompos',
                'name' => 'Pupuk Organik Vermikompos',
                'category' => 'Sarana Tani',
                'description' => 'Kompos matang kaya mikroba tanah untuk menyuburkan tanaman pangan, hortikultura, dan perkebunan.',
                'long_description' => [
                    'Pupuk Organik Vermikompos dihasilkan dari penguraian bahan organik kebun dengan bantuan cacing tanah di unit pengolahan kompos kampus. Produk yang sudah matang berwarna cokelat gelap, bertekstur remah, dan kaya mikroba tanah yang membantu memperbaiki struktur media tanam.',
                    'Dapat digunakan sebagai campuran media semai, pupuk dasar, maupun pupuk susulan pada tanaman pangan, hortikultura, dan perkebunan. Simpan di tempat sejuk dan kering serta hindari paparan sinar matahari langsung.',
                ],
                'price' => 35000,
                'stock' => 75,
                'unit' => '10 kg',
                'unit_label' => 'Karung 10 kg',
                'stock_label' => '75 Karung',
                'unit_production' => 'Unit Usaha Kampus',
                'certification' => 'Organik & Ramah Lingkungan',
                'image' => 'images/produk_pupuk.jpg',
                'image_alt' => 'Pupuk Kompos Organik Vermikompos kemasan karung',
                'status' => 'Tersedia',
            ],
            [
                'id' => 5,
                'slug' => 'paket-sayuran-hidroponik-segar',
                'name' => 'Paket Sayuran Hidroponik Segar',
                'category' => 'Tanaman Pangan',
                'description' => 'Sayuran daun renyah panen harian dari Smart Greenhouse kampus tanpa residu kimia berbahaya.',
                'long_description' => [
                    'Paket Sayuran Hidroponik Segar berisi aneka sayuran daun seperti selada, kangkung, dan sawi yang dipanen setiap pagi dari Smart Greenhouse kampus. Budidaya dilakukan dengan sistem fertigasi terkendali tanpa pestisida sintetis sehingga menghasilkan daun yang renyah dan bersih.',
                    'Setiap paket dikemas menggunakan bahan food grade dan sebaiknya disimpan di lemari pendingin untuk menjaga kesegaran. Cocok untuk konsumsi rumah tangga, katering, maupun mitra kuliner kampus.',
                ],
                'price' => 45000,
                'stock' => 24,
                'unit' => 'paket 2 kg',
                'unit_label' => 'Paket 2 kg',
                'stock_label' => '24 Paket',
                'unit_production' => 'Smart Greenhouse Kampus',
                'certification' => 'Bebas Residu Pestisida',
                'image' => 'images/prodi_agribisnis.jpg',
                'image_alt' => 'Paket Sayuran Hidroponik Segar dari Smart Greenhouse kampus',
                'status' => 'Tersedia',
            ],
            [
                'id' => 6,
                'slug' => 'bibit-kopi-arabika-unggul',
                'name' => 'Bibit Kopi Arabika Unggul',
                'category' => 'Perkebunan',
                'description' => 'Bibit kopi bersertifikat siap tanam dengan perakaran kuat hasil pemuliaan kebun pembibitan.',
                'long_description' => [
                    'Bibit Kopi Arabika Unggul merupakan hasil pemuliaan kebun pembibitan kampus dari induk produktif yang tahan terhadap penyakit karat daun. Bibit dipelihara dalam polybag berisi media organik hingga mencapai tinggi siap tanam dengan perakaran yang kuat.',
                    'Cocok untuk petani yang ingin menanam atau merehabilitasi kebun kopi arabika di dataran tinggi. Stok saat ini sedang habis dan akan tersedia kembali setelah proses aklimatisasi bibit berikutnya selesai.',
                ],
                'price' => 25000,
                'stock' => 0,
                'unit' => 'polybag',
                'unit_label' => 'Polybag Siap Tanam',
                'stock_label' => '0 Polybag',
                'unit_production' => 'Kebun Pembibitan Kampus',
                'certification' => 'Bersertifikat Benih',
                'image' => 'images/prodi_perkebunan.jpg',
                'image_alt' => 'Bibit Kopi Arabika Unggul di kebun pembibitan kampus',
                'status' => 'Stok Habis',
            ],
        ];
    }

    public static function productCategories(): array
    {
        return ['Semua', 'Tanaman Pangan', 'Perkebunan', 'Hasil Olahan', 'Sarana Tani'];
    }
}
