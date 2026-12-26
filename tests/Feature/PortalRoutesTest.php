<?php

namespace Tests\Feature;

use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalRoutesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(ProductSeeder::class);
    }

    public function test_all_public_pages_return_successful_responses(): void
    {
        $routes = [
            '/',
            '/profil',
            '/program-studi',
            '/fasilitas',
            '/berita',
            '/pengumuman',
            '/produk',
        ];

        foreach ($routes as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_home_page_shows_hero_slider_and_sample_content(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('heroSlider(', false);
        $response->assertSee('Mencetak Ahli Pertanian Modern, Tangguh, dan Berkelanjutan');
        $response->assertSee('Berita Terbaru');
        $response->assertSee('Program Studi Unggulan');
        $response->assertSee('Produk Unggulan Hasil Panen');
        $response->assertSee('Testimoni Lulusan');
        $response->assertSee('Login Admin');
    }

    public function test_news_index_lists_news_and_supports_search_and_category_filter(): void
    {
        $this->get('/berita')
            ->assertOk()
            ->assertSee('Berita &amp; Kegiatan Kampus', false)
            ->assertSee('Panen Raya Padi Varietas Unggul');

        $this->get('/berita?q=magang')
            ->assertOk()
            ->assertSee('Kerja Sama Magang Industri')
            ->assertDontSee('Tim Agribisnis Poltani Raih Juara 1');

        $this->get('/berita?kategori=Prestasi')
            ->assertOk()
            ->assertSee('Tim Agribisnis Poltani Raih Juara 1')
            ->assertDontSee('Kerja Sama Magang Industri');

        $this->get('/berita?q=tidak-ada-hasil-xyz')
            ->assertOk()
            ->assertSee('Berita tidak ditemukan');
    }

    public function test_news_detail_returns_200_and_unknown_slug_returns_404(): void
    {
        $this->get('/berita/panen-raya-padi-varietas-unggul-kenaikan-produktivitas-18-persen')
            ->assertOk()
            ->assertSee('Panen Raya Padi Varietas Unggul')
            ->assertSee('Berita Lainnya');

        $this->get('/berita/slug-tidak-dikenal')->assertNotFound();
    }

    public function test_announcement_index_and_detail_pages(): void
    {
        $this->get('/pengumuman')
            ->assertOk()
            ->assertSee('Pengumuman Kampus')
            ->assertSee('Penerimaan Mahasiswa Baru Jalur Prestasi 2027/2028');

        $this->get('/pengumuman/penerimaan-mahasiswa-baru-jalur-prestasi-2027-2028')
            ->assertOk()
            ->assertSee('Pengumuman Lainnya');

        $this->get('/pengumuman/tidak-ada')->assertNotFound();
    }

    public function test_product_catalog_shows_six_products_with_required_fields(): void
    {
        $response = $this->get('/produk');

        $response->assertOk();
        $response->assertSee('Menampilkan');
        $response->assertSee('Katalog Produk Pertanian');
        $response->assertSee('Beras Organik Pandan Wangi');
        $response->assertSee('Kopi Arabika Dataran Tinggi');
        $response->assertSee('Madu Hutan Murni Multiflora');
        $response->assertSee('Pupuk Organik Vermikompos');
        $response->assertSee('Paket Sayuran Hidroponik Segar');
        $response->assertSee('Bibit Kopi Arabika Unggul');
        $response->assertSee('Rp 85.000');
        $response->assertSee('Tersedia');
        $response->assertSee('Stok Habis');
        $response->assertSee('Lihat Detail');
    }

    public function test_product_catalog_supports_search_category_filter_and_empty_state(): void
    {
        $this->get('/produk?q=kopi')
            ->assertOk()
            ->assertSee('Kopi Arabika Dataran Tinggi')
            ->assertSee('Bibit Kopi Arabika Unggul')
            ->assertDontSee('Madu Hutan Murni Multiflora');

        $this->get('/produk?kategori=Perkebunan')
            ->assertOk()
            ->assertSee('Kopi Arabika Dataran Tinggi')
            ->assertSee('Bibit Kopi Arabika Unggul')
            ->assertDontSee('Beras Organik Pandan Wangi');

        $this->get('/produk?kategori=Perkebunan&q=bibit')
            ->assertOk()
            ->assertSee('Bibit Kopi Arabika Unggul')
            ->assertDontSee('Kopi Arabika Dataran Tinggi');

        $this->get('/produk?q=produk-yang-tidak-ada')
            ->assertOk()
            ->assertSee('Produk tidak ditemukan')
            ->assertSee('Tampilkan Semua Produk');
    }

    public function test_product_detail_pages_for_available_and_out_of_stock_products(): void
    {
        $this->get('/produk/beras-organik-pandan-wangi')
            ->assertOk()
            ->assertSee('Beras Organik Pandan Wangi')
            ->assertSee('Rp 85.000')
            ->assertSee('5 kg')
            ->assertSee('48 unit')
            ->assertSee('Hubungi Unit Usaha Kampus')
            ->assertSee('Lihat Produk Lainnya');

        $this->get('/produk/bibit-kopi-arabika-unggul')
            ->assertOk()
            ->assertSee('Bibit Kopi Arabika Unggul')
            ->assertSee('Stok Habis')
            ->assertSee('Stok habis (0 unit)')
            ->assertSee('Tanya Ketersediaan Produk');

        $this->get('/produk/tidak-ada')->assertNotFound();
    }

    public function test_mobile_navigation_drawer_and_alpine_bundle_are_present(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('id="mobile-nav"', false);
        $response->assertSee('aria-controls="mobile-nav"', false);
        $response->assertSee('x-data="{ mobileOpen: false }"', false);
    }
}
