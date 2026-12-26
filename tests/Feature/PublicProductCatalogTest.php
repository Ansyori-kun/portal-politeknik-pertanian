<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicProductCatalogTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Teh Hijau Organik',
            'category' => 'Perkebunan',
            'description' => "Teh hijau organik dari kebun percobaan kampus.\nDipetik dan dikeringkan secara alami.",
            'price' => 45000,
            'stock' => 12,
            'unit' => '100 gr',
            'status' => Product::STATUS_AVAILABLE,
        ], $overrides);
    }

    private function fakePng(string $name = 'produk.png'): UploadedFile
    {
        $binary = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');

        return UploadedFile::fake()->createWithContent($name, $binary);
    }

    public function test_catalog_lists_database_products_with_pagination_and_placeholder_image(): void
    {
        foreach (range(1, 7) as $number) {
            Product::factory()->create([
                'name' => "Produk Katalog {$number}",
                'slug' => "produk-katalog-{$number}",
                'category' => 'Tanaman Pangan',
                'description' => "Deskripsi produk katalog {$number}.",
                'price' => $number * 10000,
                'stock' => $number,
                'unit' => 'kg',
                'image' => null,
                'status' => Product::STATUS_AVAILABLE,
            ]);
        }

        // Enam produk per halaman, diurutkan berdasarkan nama.
        $this->get('/produk')
            ->assertOk()
            ->assertSee('Menampilkan')
            ->assertSee('7')
            ->assertSee('Produk Katalog 1')
            ->assertSee('Produk Katalog 6')
            ->assertSee('Rp 60.000')
            ->assertSee('Belum ada gambar untuk Produk Katalog 1', false)
            ->assertDontSee('Produk Katalog 7')
            ->assertSee('page=2', false);

        $this->get('/produk?page=2')
            ->assertOk()
            ->assertSee('Produk Katalog 7')
            ->assertSee('Rp 70.000')
            ->assertDontSee('Produk Katalog 1');
    }

    public function test_catalog_empty_state_when_database_has_no_products(): void
    {
        $this->get('/produk')
            ->assertOk()
            ->assertSee('Belum ada produk')
            ->assertDontSee('Produk tidak ditemukan');

        $this->get('/')
            ->assertOk()
            ->assertSee('Belum ada produk unggulan yang ditampilkan');
    }

    public function test_catalog_searches_with_where_like_and_filters_by_category(): void
    {
        Product::factory()->create([
            'name' => 'Kopi Gayo Premium',
            'slug' => 'kopi-gayo-premium',
            'category' => 'Perkebunan',
            'description' => 'Biji kopi arabika pilihan.',
            'unit' => '250 gr',
        ]);
        Product::factory()->create([
            'name' => 'Beras Merah Sehat',
            'slug' => 'beras-merah-sehat',
            'category' => 'Tanaman Pangan',
            'description' => 'Beras organik tanpa pestisida.',
            'unit' => '5 kg',
        ]);
        Product::factory()->create([
            'name' => 'Madu Hutan',
            'slug' => 'madu-hutan',
            'category' => 'Hasil Olahan',
            'description' => 'Madu lebah liar.',
            'unit' => '500 ml',
        ]);
        Product::factory()->create([
            'name' => 'Pupuk Kompos',
            'slug' => 'pupuk-kompos',
            'category' => 'Sarana Tani',
            'description' => 'Pupuk penyubur kopi dan sayuran.',
            'unit' => '10 kg',
        ]);

        // Pencarian nama.
        $this->get('/produk?q=gayo')
            ->assertOk()
            ->assertSee('Kopi Gayo Premium')
            ->assertDontSee('Beras Merah Sehat')
            ->assertDontSee('Madu Hutan');

        // Pencarian deskripsi (produk lain tetap ikut karena deskripsinya memuat "kopi").
        $this->get('/produk?q=kopi')
            ->assertOk()
            ->assertSee('Kopi Gayo Premium')
            ->assertSee('Pupuk Kompos')
            ->assertDontSee('Beras Merah Sehat')
            ->assertDontSee('Madu Hutan');

        // Pencarian kategori.
        $this->get('/produk?q=Perkebunan')
            ->assertOk()
            ->assertSee('Kopi Gayo Premium')
            ->assertDontSee('Beras Merah Sehat');

        // Pencarian satuan.
        $this->get('/produk?q=kg')
            ->assertOk()
            ->assertSee('Beras Merah Sehat')
            ->assertSee('Pupuk Kompos')
            ->assertDontSee('Kopi Gayo Premium');

        // Filter kategori.
        $this->get('/produk?kategori=Perkebunan')
            ->assertOk()
            ->assertSee('Kopi Gayo Premium')
            ->assertDontSee('Beras Merah Sehat')
            ->assertDontSee('Madu Hutan');

        // Kombinasi pencarian dan kategori.
        $this->get('/produk?kategori=Tanaman Pangan&q=organik')
            ->assertOk()
            ->assertSee('Beras Merah Sehat')
            ->assertDontSee('Pupuk Kompos');

        // Kategori tidak dikenal diabaikan (kembali ke Semua).
        $this->get('/produk?kategori=Tidak%20Dikenal')
            ->assertOk()
            ->assertSee('Kopi Gayo Premium')
            ->assertSee('Beras Merah Sehat')
            ->assertSee('Madu Hutan')
            ->assertSee('Pupuk Kompos');

        // Pencarian tanpa hasil.
        $this->get('/produk?q=tidak-ada-produk')
            ->assertOk()
            ->assertSee('Produk tidak ditemukan')
            ->assertSee('Tampilkan Semua Produk');
    }

    public function test_catalog_pagination_links_keep_search_query_string(): void
    {
        foreach (range(1, 7) as $number) {
            Product::factory()->create([
                'name' => "Rempah Nusantara {$number}",
                'slug' => "rempah-nusantara-{$number}",
                'category' => 'Perkebunan',
                'unit' => '100 gr',
            ]);
        }
        Product::factory()->create([
            'name' => 'Produk Lain',
            'slug' => 'produk-lain',
            'category' => 'Tanaman Pangan',
        ]);

        $this->get('/produk?q=rempah')
            ->assertOk()
            ->assertSee('Rempah Nusantara 1')
            ->assertSee('Rempah Nusantara 6')
            ->assertDontSee('Rempah Nusantara 7')
            ->assertDontSee('Produk Lain')
            ->assertSee('q=rempah', false)
            ->assertSee('page=2', false);

        $this->get('/produk?q=rempah&page=2')
            ->assertOk()
            ->assertSee('Rempah Nusantara 7')
            ->assertDontSee('Rempah Nusantara 1')
            ->assertDontSee('Produk Lain');
    }

    public function test_homepage_features_available_database_products_first(): void
    {
        foreach (['Anggur', 'Belimbing', 'Cempedak'] as $index => $name) {
            Product::factory()->available()->create([
                'name' => "Produk Tersedia {$name}",
                'slug' => 'produk-tersedia-'.strtolower($name),
                'image' => null,
                'description' => "Deskripsi {$name}.",
            ]);
        }
        Product::factory()->outOfStock()->create([
            'name' => 'Produk Stok Kosong',
            'slug' => 'produk-stok-kosong',
            'image' => null,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Produk Tersedia Anggur')
            ->assertSee('Produk Tersedia Belimbing')
            ->assertSee('Produk Tersedia Cempedak')
            ->assertDontSee('Produk Stok Kosong');
    }

    public function test_admin_crud_changes_are_reflected_in_public_catalog_and_detail(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();

        // 1. Admin menambah produk -> tampil di katalog publik.
        $this->actingAs($admin)
            ->post('/admin/produk', $this->payload([
                'image' => $this->fakePng('teh-hijau.png'),
            ]))
            ->assertRedirect(route('admin.products.index', absolute: false));

        $product = Product::query()->where('slug', 'teh-hijau-organik')->firstOrFail();
        Storage::disk('public')->assertExists($product->image);

        $this->get('/produk?q=teh%20hijau')
            ->assertOk()
            ->assertSee('Teh Hijau Organik')
            ->assertSee('Rp 45.000')
            ->assertSee('Perkebunan')
            ->assertSee($product->image_url, false)
            ->assertSee(route('products.show', $product->slug), false);

        $this->get('/produk/teh-hijau-organik')
            ->assertOk()
            ->assertSee('Teh Hijau Organik')
            ->assertSee('Rp 45.000')
            ->assertSee('12 unit')
            ->assertSee('Teh hijau organik dari kebun percobaan kampus.')
            ->assertSee('Dipetik dan dikeringkan secara alami.')
            ->assertSee('Hubungi Unit Usaha Kampus');

        // 2. Admin memperbarui produk -> slug & data publik ikut berubah.
        $this->actingAs($admin)
            ->put("/admin/produk/{$product->slug}", $this->payload([
                'name' => 'Teh Hijau Premium',
                'price' => 52500,
                'stock' => 0,
                'status' => Product::STATUS_OUT_OF_STOCK,
            ]))
            ->assertRedirect(route('admin.products.index', absolute: false));

        $product->refresh();

        $this->get('/produk/teh-hijau-organik')->assertNotFound();

        $this->get('/produk/teh-hijau-premium')
            ->assertOk()
            ->assertSee('Teh Hijau Premium')
            ->assertSee('Rp 52.500')
            ->assertSee('Stok Habis')
            ->assertSee('Stok habis (0 unit)')
            ->assertSee('Tanya Ketersediaan Produk')
            ->assertDontSee('Hubungi Unit Usaha Kampus');

        $this->get('/produk?q=premium')
            ->assertOk()
            ->assertSee('Teh Hijau Premium')
            ->assertDontSee('Teh Hijau Organik');

        // 3. Admin menghapus produk -> hilang dari katalog publik dan gambar terhapus.
        $image = $product->image;

        $this->actingAs($admin)
            ->delete("/admin/produk/{$product->slug}")
            ->assertRedirect(route('admin.products.index', absolute: false));

        Storage::disk('public')->assertMissing($image);

        $this->get('/produk/teh-hijau-premium')->assertNotFound();

        $this->get('/produk?q=premium')
            ->assertOk()
            ->assertSee('Belum ada produk')
            ->assertDontSee('Teh Hijau Premium');
    }
}
