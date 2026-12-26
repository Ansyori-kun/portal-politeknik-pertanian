<?php

namespace Tests\Feature\Admin;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $editor;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('filesystems.product_disk', 'public');
        Storage::fake('public');

        $this->admin = User::factory()->admin()->create();
        $this->editor = User::factory()->editor()->create();
    }

    /**
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Teh Hijau Organik',
            'category' => 'Perkebunan',
            'description' => 'Teh hijau organik dari kebun percobaan kampus.',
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

    private function fakeGif(string $name = 'animasi.gif'): UploadedFile
    {
        $binary = base64_decode('R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==');

        return UploadedFile::fake()->createWithContent($name, $binary);
    }

    public function test_admin_can_see_product_list_with_search_and_pagination(): void
    {
        foreach (range(1, 5) as $number) {
            Product::factory()->create([
                'name' => "Produk Uji {$number}",
                'slug' => "produk-uji-{$number}",
                'category' => 'Sarana Tani',
            ]);
        }
        Product::factory()->create([
            'name' => 'Kopi Robusta',
            'slug' => 'kopi-robusta',
            'category' => 'Perkebunan',
        ]);

        // Halaman 1: 4 produk per halaman (sesuai desain Stitch).
        $this->actingAs($this->admin)->get('/admin/produk')
            ->assertOk()
            ->assertSee('Menampilkan 1–4 dari 6 produk')
            ->assertSee('Kopi Robusta')
            ->assertSee('Produk Uji 1')
            ->assertDontSee('Produk Uji 5')
            ->assertSee('Tambah Produk')
            ->assertSee('Edit')
            ->assertSee('Hapus');

        // Halaman 2: sisa 2 produk, tautan pagination mempertahankan halaman.
        $this->actingAs($this->admin)->get('/admin/produk?page=2')
            ->assertOk()
            ->assertSee('Menampilkan 5–6 dari 6 produk')
            ->assertSee('Produk Uji 5')
            ->assertDontSee('Kopi Robusta');

        // Pencarian nama (whereLike, tidak peka huruf besar/kecil).
        $this->actingAs($this->admin)->get('/admin/produk?q=kopi')
            ->assertOk()
            ->assertSee('Menampilkan 1–1 dari 1 produk')
            ->assertSee('Kopi Robusta')
            ->assertDontSee('Produk Uji 1');

        // Pencarian kategori.
        $this->actingAs($this->admin)->get('/admin/produk?q=Perkebunan')
            ->assertOk()
            ->assertSee('Kopi Robusta')
            ->assertDontSee('Produk Uji 1');

        // Pencarian slug.
        $this->actingAs($this->admin)->get('/admin/produk?q=produk-uji-3')
            ->assertOk()
            ->assertSee('Produk Uji 3')
            ->assertDontSee('Kopi Robusta');

        // Pencarian tanpa hasil.
        $this->actingAs($this->admin)->get('/admin/produk?q=tidak-ada-produk')
            ->assertOk()
            ->assertSee('Tidak ada produk yang cocok dengan pencarian')
            ->assertSee('Tampilkan Semua Produk');
    }

    public function test_pagination_links_keep_search_query_string(): void
    {
        foreach (range(1, 6) as $number) {
            Product::factory()->create([
                'name' => "Pupuk Uji {$number}",
                'slug' => "pupuk-uji-{$number}",
                'category' => 'Sarana Tani',
            ]);
        }

        $response = $this->actingAs($this->admin)->get('/admin/produk?q=Pupuk');

        $response->assertOk();
        $response->assertSee('Menampilkan 1–4 dari 6 produk');
        $response->assertSee('q=Pupuk', false);
    }

    public function test_admin_can_open_create_product_form(): void
    {
        $this->actingAs($this->admin)->get('/admin/produk/create')
            ->assertOk()
            ->assertSee('Formulir Tambah Produk')
            ->assertSee('name="name"', false)
            ->assertSee('name="category"', false)
            ->assertSee('name="description"', false)
            ->assertSee('name="price"', false)
            ->assertSee('name="stock"', false)
            ->assertSee('name="unit"', false)
            ->assertSee('name="image"', false)
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('Simpan Produk');
    }

    public function test_admin_can_store_product_without_image_and_slug_is_generated(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/produk', $this->validPayload([
            'slug' => 'slug-tidak-boleh-diisi-manual',
        ]));

        $response->assertRedirect(route('admin.products.index', absolute: false));
        $response->assertSessionHas('status', 'Produk "Teh Hijau Organik" berhasil ditambahkan.');

        $product = Product::query()->where('name', 'Teh Hijau Organik')->firstOrFail();

        $this->assertSame('teh-hijau-organik', $product->slug);
        $this->assertSame('Perkebunan', $product->category);
        $this->assertSame('45,000.00', number_format((float) $product->price, 2));
        $this->assertSame(12, $product->stock);
        $this->assertSame('100 gr', $product->unit);
        $this->assertSame(Product::STATUS_AVAILABLE, $product->status);
        $this->assertNull($product->image);

        $this->actingAs($this->admin)->get('/admin/produk')
            ->assertSee('Teh Hijau Organik')
            ->assertSee('teh-hijau-organik');
    }

    public function test_admin_can_store_product_with_image_on_configured_disk(): void
    {
        $file = $this->fakePng('teh-hijau.png');

        $response = $this->actingAs($this->admin)->post('/admin/produk', $this->validPayload([
            'image' => $file,
        ]));

        $response->assertRedirect(route('admin.products.index', absolute: false));

        $product = Product::query()->where('slug', 'teh-hijau-organik')->firstOrFail();

        $this->assertNotNull($product->image);
        $this->assertStringStartsWith('products/', $product->image);
        $this->assertStringEndsWith('.png', $product->image);
        Storage::disk('public')->assertExists($product->image);
        $this->assertTrue($product->hasStoredImage());
        $this->assertStringContainsString($product->image, (string) $product->image_url);
    }

    public function test_image_is_stored_using_configured_product_disk(): void
    {
        config()->set('filesystems.product_disk', 'khusus_produk');
        config()->set('filesystems.disks.khusus_produk', [
            'driver' => 'local',
            'root' => storage_path('framework/testing/khusus_produk'),
            'url' => 'http://localhost/storage-khusus',
            'visibility' => 'public',
            'throw' => false,
        ]);
        Storage::fake('khusus_produk');

        $this->actingAs($this->admin)->post('/admin/produk', $this->validPayload([
            'image' => $this->fakePng(),
        ]))->assertRedirect(route('admin.products.index', absolute: false));

        $product = Product::query()->where('slug', 'teh-hijau-organik')->firstOrFail();

        Storage::disk('khusus_produk')->assertExists($product->image);
        Storage::disk('public')->assertMissing($product->image);
    }

    public function test_slug_is_unique_when_product_name_already_exists(): void
    {
        Product::factory()->create([
            'name' => 'Beras Organik',
            'slug' => 'beras-organik',
            'category' => 'Tanaman Pangan',
        ]);

        $this->actingAs($this->admin)->post('/admin/produk', $this->validPayload([
            'name' => 'Beras Organik',
            'category' => 'Tanaman Pangan',
        ]))->assertRedirect(route('admin.products.index', absolute: false));

        $this->actingAs($this->admin)->post('/admin/produk', $this->validPayload([
            'name' => 'Beras Organik',
            'category' => 'Tanaman Pangan',
        ]))->assertRedirect(route('admin.products.index', absolute: false));

        $this->assertDatabaseHas('products', ['slug' => 'beras-organik']);
        $this->assertDatabaseHas('products', ['slug' => 'beras-organik-2']);
        $this->assertDatabaseHas('products', ['slug' => 'beras-organik-3']);
        $this->assertSame(3, Product::query()->where('name', 'Beras Organik')->count());
    }

    public function test_store_validation_rejects_invalid_fields(): void
    {
        $this->actingAs($this->admin)
            ->from('/admin/produk/create')
            ->post('/admin/produk', [
                'name' => '',
                'category' => 'Kategori Tidak Ada',
                'description' => '',
                'price' => -1,
                'stock' => -5,
                'unit' => '',
                'status' => 'Nonaktif',
            ])
            ->assertRedirect('/admin/produk/create')
            ->assertSessionHasErrors(['name', 'category', 'description', 'price', 'stock', 'unit', 'status']);

        $this->assertDatabaseCount('products', 0);
    }

    public function test_price_and_stock_cannot_be_negative_or_non_numeric(): void
    {
        $this->actingAs($this->admin)->post('/admin/produk', $this->validPayload([
            'price' => '-0.01',
            'stock' => -1,
        ]))->assertSessionHasErrors([
            'price' => 'Harga tidak boleh negatif.',
            'stock' => 'Stok tidak boleh negatif.',
        ]);

        $this->actingAs($this->admin)->post('/admin/produk', $this->validPayload([
            'price' => 'gratis',
            'stock' => '12.5',
        ]))->assertSessionHasErrors([
            'price' => 'Harga harus berupa angka.',
            'stock' => 'Stok harus berupa bilangan bulat.',
        ]);

        $this->assertDatabaseCount('products', 0);
    }

    public function test_zero_price_and_zero_stock_are_allowed(): void
    {
        $this->actingAs($this->admin)->post('/admin/produk', $this->validPayload([
            'price' => 0,
            'stock' => 0,
            'status' => Product::STATUS_OUT_OF_STOCK,
        ]))->assertRedirect(route('admin.products.index', absolute: false));

        $product = Product::query()->where('slug', 'teh-hijau-organik')->firstOrFail();

        $this->assertSame('0.00', $product->price);
        $this->assertSame(0, $product->stock);
        $this->assertSame(Product::STATUS_OUT_OF_STOCK, $product->status);
        $this->assertFalse($product->isAvailable());
    }

    public function test_image_validation_rejects_disallowed_format_and_oversized_file(): void
    {
        $this->actingAs($this->admin)->post('/admin/produk', $this->validPayload([
            'image' => $this->fakeGif(),
        ]))->assertSessionHasErrors(['image' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.']);

        // Berkas teks dengan ekstensi .png harus ditolak (MIME dideteksi dari isi berkas).
        $notAnImage = tempnam(sys_get_temp_dir(), 'produk');
        file_put_contents($notAnImage, 'ini bukan gambar');

        try {
            $this->actingAs($this->admin)->post('/admin/produk', $this->validPayload([
                'image' => new UploadedFile($notAnImage, 'dokumen.png', 'image/png', null, true),
            ]))->assertSessionHasErrors('image');
        } finally {
            @unlink($notAnImage);
        }

        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');
        $this->actingAs($this->admin)->post('/admin/produk', $this->validPayload([
            'image' => UploadedFile::fake()->createWithContent('besar.png', $png.str_repeat("\0", 2 * 1024 * 1024)),
        ]))->assertSessionHasErrors(['image' => 'Ukuran gambar maksimal 2 MB.']);

        $this->assertDatabaseCount('products', 0);
        $this->assertEmpty(Storage::disk('public')->allFiles('products'));
    }

    public function test_webp_and_jpg_images_are_allowed(): void
    {
        // Minimal JPEG & WEBP headers so finfo mengenali tipe MIME-nya.
        $jpeg = "\xFF\xD8\xFF\xE0\x00\x10JFIF\x00\x01\x01\x00\x00\x01\x00\x01\x00\x00\xFF\xD9";
        $webp = 'RIFF'.pack('V', 12).'WEBPVP8 '.pack('V', 0);

        $this->actingAs($this->admin)->post('/admin/produk', $this->validPayload([
            'name' => 'Produk JPEG',
            'image' => UploadedFile::fake()->createWithContent('foto.jpg', $jpeg),
        ]))->assertSessionHasNoErrors()->assertRedirect(route('admin.products.index', absolute: false));

        $this->actingAs($this->admin)->post('/admin/produk', $this->validPayload([
            'name' => 'Produk WEBP',
            'image' => UploadedFile::fake()->createWithContent('foto.webp', $webp),
        ]))->assertSessionHasNoErrors()->assertRedirect(route('admin.products.index', absolute: false));

        $this->assertDatabaseCount('products', 2);
    }

    public function test_admin_can_open_edit_form_with_existing_values(): void
    {
        $product = Product::factory()->create([
            'name' => 'Kopi Arabika Gayo',
            'slug' => 'kopi-arabika-gayo',
            'category' => 'Perkebunan',
            'price' => 78000,
            'stock' => 9,
            'unit' => '250 gr',
            'status' => Product::STATUS_AVAILABLE,
        ]);

        $this->actingAs($this->admin)->get("/admin/produk/{$product->slug}/edit")
            ->assertOk()
            ->assertSee('Formulir Edit Produk')
            ->assertSee('Kopi Arabika Gayo')
            ->assertSee('kopi-arabika-gayo')
            ->assertSee('value="78000"', false)
            ->assertSee('Perbarui Produk')
            ->assertSee(route('admin.products.update', $product), false);
    }

    public function test_admin_can_update_product_and_slug_regenerates_when_name_changes(): void
    {
        $product = Product::factory()->create([
            'name' => 'Kopi Arabika Gayo',
            'slug' => 'kopi-arabika-gayo',
            'category' => 'Perkebunan',
            'price' => 78000,
            'stock' => 9,
            'unit' => '250 gr',
            'image' => 'images/produk_kopi.jpg',
            'status' => Product::STATUS_AVAILABLE,
        ]);

        $response = $this->actingAs($this->admin)->put("/admin/produk/{$product->slug}", [
            'name' => 'Kopi Arabika Gayo Premium',
            'category' => 'Perkebunan',
            'description' => 'Biji kopi pilihan petik merah.',
            'price' => 92000.5,
            'stock' => 20,
            'unit' => '250 gr',
            'status' => Product::STATUS_AVAILABLE,
        ]);

        $response->assertRedirect(route('admin.products.index', absolute: false));
        $response->assertSessionHas('status', 'Produk "Kopi Arabika Gayo Premium" berhasil diperbarui.');

        $product->refresh();

        $this->assertSame('Kopi Arabika Gayo Premium', $product->name);
        $this->assertSame('kopi-arabika-gayo-premium', $product->slug);
        $this->assertSame('92000.50', $product->price);
        $this->assertSame(20, $product->stock);
        // Gambar lama dipertahankan karena tidak ada unggahan baru.
        $this->assertSame('images/produk_kopi.jpg', $product->image);
    }

    public function test_update_keeps_slug_when_name_is_unchanged_and_avoids_duplicate_slugs(): void
    {
        $existing = Product::factory()->create([
            'name' => 'Madu Hutan',
            'slug' => 'madu-hutan',
            'category' => 'Hasil Olahan',
        ]);
        $product = Product::factory()->create([
            'name' => 'Madu Hutan Murni',
            'slug' => 'madu-hutan-murni',
            'category' => 'Hasil Olahan',
        ]);

        // Ubah field lain tanpa mengubah nama: slug tetap.
        $this->actingAs($this->admin)->put("/admin/produk/{$product->slug}", [
            'name' => 'Madu Hutan Murni',
            'category' => 'Hasil Olahan',
            'description' => 'Deskripsi diperbarui.',
            'price' => 115000,
            'stock' => 8,
            'unit' => '500 ml',
            'status' => Product::STATUS_AVAILABLE,
        ])->assertRedirect(route('admin.products.index', absolute: false));

        $this->assertSame('madu-hutan-murni', $product->fresh()->slug);

        // Ubah nama menjadi nama yang sudah dipakai produk lain: slug unik baru.
        $this->actingAs($this->admin)->put("/admin/produk/{$product->slug}", [
            'name' => 'Madu Hutan',
            'category' => 'Hasil Olahan',
            'description' => 'Deskripsi diperbarui.',
            'price' => 115000,
            'stock' => 8,
            'unit' => '500 ml',
            'status' => Product::STATUS_AVAILABLE,
        ])->assertRedirect(route('admin.products.index', absolute: false));

        $product->refresh();

        $this->assertSame('madu-hutan-2', $product->slug);
        $this->assertSame('madu-hutan', $existing->fresh()->slug);
    }

    public function test_admin_can_replace_image_and_old_file_is_deleted(): void
    {
        $this->actingAs($this->admin)->post('/admin/produk', $this->validPayload([
            'image' => $this->fakePng('lama.png'),
        ]))->assertRedirect(route('admin.products.index', absolute: false));

        $product = Product::query()->where('slug', 'teh-hijau-organik')->firstOrFail();
        $oldImage = $product->image;

        Storage::disk('public')->assertExists($oldImage);

        $this->actingAs($this->admin)->put("/admin/produk/{$product->slug}", $this->validPayload([
            'name' => 'Teh Hijau Organik Baru',
            'image' => $this->fakePng('baru.png'),
        ]))->assertRedirect(route('admin.products.index', absolute: false));

        $product->refresh();

        $this->assertNotSame($oldImage, $product->image);
        $this->assertSame('teh-hijau-organik-baru', $product->slug);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($product->image);
    }

    public function test_updating_with_legacy_design_image_does_not_delete_public_asset(): void
    {
        $legacyPath = 'images/produk_beras.jpg';
        $this->assertFileExists(public_path($legacyPath));

        $product = Product::factory()->create([
            'name' => 'Beras Lama',
            'slug' => 'beras-lama',
            'category' => 'Tanaman Pangan',
            'image' => $legacyPath,
        ]);

        $this->actingAs($this->admin)->put("/admin/produk/{$product->slug}", $this->validPayload([
            'name' => 'Beras Lama',
            'category' => 'Tanaman Pangan',
            'image' => $this->fakePng('baru.png'),
        ]))->assertRedirect(route('admin.products.index', absolute: false));

        $this->assertFileExists(public_path($legacyPath));
        Storage::disk('public')->assertExists($product->fresh()->image);
    }

    public function test_update_validation_rejects_invalid_data(): void
    {
        $product = Product::factory()->create(['slug' => 'produk-valid']);

        $this->actingAs($this->admin)->from("/admin/produk/{$product->slug}/edit")
            ->put("/admin/produk/{$product->slug}", [
                'name' => '',
                'category' => 'Tidak Ada',
                'description' => '',
                'price' => -500,
                'stock' => -2,
                'unit' => '',
                'status' => 'Salah',
                'image' => $this->fakeGif(),
            ])
            ->assertRedirect("/admin/produk/{$product->slug}/edit")
            ->assertSessionHasErrors(['name', 'category', 'description', 'price', 'stock', 'unit', 'status', 'image']);

        $this->assertSame('produk-valid', $product->fresh()->slug);
    }

    public function test_admin_can_delete_product_and_its_stored_image(): void
    {
        $this->actingAs($this->admin)->post('/admin/produk', $this->validPayload([
            'image' => $this->fakePng(),
        ]))->assertRedirect(route('admin.products.index', absolute: false));

        $product = Product::query()->where('slug', 'teh-hijau-organik')->firstOrFail();
        $image = $product->image;

        Storage::disk('public')->assertExists($image);

        $response = $this->actingAs($this->admin)->delete("/admin/produk/{$product->slug}");

        $response->assertRedirect(route('admin.products.index', absolute: false));
        $response->assertSessionHas('status', 'Produk "Teh Hijau Organik" berhasil dihapus.');

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing($image);
    }

    public function test_deleting_product_with_legacy_image_keeps_public_asset(): void
    {
        $legacyPath = 'images/produk_kopi.jpg';
        $product = Product::factory()->create([
            'name' => 'Kopi Lama',
            'slug' => 'kopi-lama',
            'image' => $legacyPath,
        ]);

        $this->actingAs($this->admin)->delete("/admin/produk/{$product->slug}")
            ->assertRedirect(route('admin.products.index', absolute: false));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        $this->assertFileExists(public_path($legacyPath));
    }

    public function test_editor_gets_403_for_every_product_management_action(): void
    {
        $product = Product::factory()->create([
            'name' => 'Produk Editor',
            'slug' => 'produk-editor',
            'image' => 'images/produk_kopi.jpg',
        ]);

        $this->actingAs($this->editor)->get('/admin/produk')->assertForbidden();
        $this->actingAs($this->editor)->get('/admin/produk/create')->assertForbidden();
        $this->actingAs($this->editor)->get("/admin/produk/{$product->slug}/edit")->assertForbidden();

        $this->actingAs($this->editor)->post('/admin/produk', $this->validPayload([
            'name' => 'Produk Ilegal',
        ]))->assertForbidden();

        $this->actingAs($this->editor)->put("/admin/produk/{$product->slug}", $this->validPayload([
            'name' => 'Diubah Editor',
        ]))->assertForbidden();

        $this->actingAs($this->editor)->delete("/admin/produk/{$product->slug}")->assertForbidden();

        $this->assertDatabaseCount('products', 1);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Produk Editor',
            'slug' => 'produk-editor',
        ]);
        $this->assertDatabaseMissing('products', ['name' => 'Produk Ilegal']);
        Storage::disk('public')->assertDirectoryEmpty('products');
    }

    public function test_editor_cannot_upload_image_through_product_endpoint(): void
    {
        $this->actingAs($this->editor)->post('/admin/produk', $this->validPayload([
            'image' => $this->fakePng(),
        ]))->assertForbidden();

        $this->assertDatabaseCount('products', 0);
        Storage::disk('public')->assertDirectoryEmpty('products');
    }

    public function test_guest_is_redirected_to_login_for_every_product_management_action(): void
    {
        $product = Product::factory()->create(['slug' => 'produk-tamu']);

        $this->get('/admin/produk')->assertRedirect(route('login'));
        $this->get('/admin/produk/create')->assertRedirect(route('login'));
        $this->post('/admin/produk', $this->validPayload())->assertRedirect(route('login'));
        $this->get("/admin/produk/{$product->slug}/edit")->assertRedirect(route('login'));
        $this->put("/admin/produk/{$product->slug}", $this->validPayload())->assertRedirect(route('login'));
        $this->delete("/admin/produk/{$product->slug}")->assertRedirect(route('login'));

        $this->assertDatabaseCount('products', 1);
    }

    public function test_admin_gets_404_for_unknown_product_slug(): void
    {
        $this->actingAs($this->admin)->get('/admin/produk/tidak-ada/edit')->assertNotFound();
        $this->actingAs($this->admin)->put('/admin/produk/tidak-ada', $this->validPayload())->assertNotFound();
        $this->actingAs($this->admin)->delete('/admin/produk/tidak-ada')->assertNotFound();
    }
}
