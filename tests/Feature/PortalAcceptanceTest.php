<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pengujian penerimaan Portal Politeknik Pertanian.
 *
 * Seluruh data dibuat melalui factory pada database testing (SQLite in-memory)
 * sehingga pengujian tidak bergantung pada data manual atau isi database lokal.
 */
class PortalAcceptanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_can_be_opened(): void
    {
        $paths = [
            '/',
            '/profil',
            '/program-studi',
            '/fasilitas',
            '/berita',
            '/pengumuman',
            '/produk',
        ];

        foreach ($paths as $path) {
            $this->get($path)
                ->assertOk();
        }
    }

    public function test_admin_can_access_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Admin Pengujian',
        ]);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Selamat datang, Admin Pengujian')
            ->assertSee('Ringkasan Data');
    }

    public function test_admin_can_create_product(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'name' => 'Teh Hijau Organik',
                'category' => 'Perkebunan',
                'description' => 'Teh hijau organik hasil kebun percobaan kampus.',
                'price' => 45000,
                'stock' => 12,
                'unit' => '100 gr',
                'status' => Product::STATUS_AVAILABLE,
            ]);

        $response
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('status');

        $product = Product::query()->where('name', 'Teh Hijau Organik')->first();

        $this->assertNotNull($product);
        $this->assertSame('teh-hijau-organik', $product->slug);
        $this->assertSame('Perkebunan', $product->category);
        $this->assertSame(45000.0, (float) $product->price);
        $this->assertSame(12, $product->stock);
        $this->assertSame('100 gr', $product->unit);
        $this->assertSame(Product::STATUS_AVAILABLE, $product->status);

        $this->actingAs($admin)
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('Teh Hijau Organik');
    }

    public function test_editor_gets_403_on_user_management(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get('/admin/pengguna')
            ->assertForbidden()
            ->assertStatus(403);
    }

    public function test_editor_gets_403_on_product_crud(): void
    {
        $editor = User::factory()->editor()->create();
        $product = Product::factory()->create([
            'name' => 'Produk Awal',
            'slug' => 'produk-awal',
            'stock' => 8,
        ]);

        $payload = [
            'name' => 'Produk Tidak Sah',
            'category' => 'Hasil Olahan',
            'description' => 'Produk ini tidak boleh dibuat oleh editor.',
            'price' => 15000,
            'stock' => 4,
            'unit' => '250 ml',
            'status' => Product::STATUS_AVAILABLE,
        ];

        // Daftar dan formulir tambah.
        $this->actingAs($editor)->get(route('admin.products.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.products.create'))->assertForbidden();

        // Simpan produk baru.
        $this->actingAs($editor)->post(route('admin.products.store'), $payload)->assertForbidden();

        // Formulir ubah, perbarui, dan hapus produk yang sudah ada.
        $this->actingAs($editor)->get(route('admin.products.edit', $product))->assertForbidden();
        $this->actingAs($editor)
            ->put(route('admin.products.update', $product), array_merge($payload, [
                'name' => 'Produk Diubah Editor',
            ]))
            ->assertForbidden();
        $this->actingAs($editor)->delete(route('admin.products.destroy', $product))->assertForbidden();

        // Tidak ada perubahan data yang lolos dari editor.
        $this->assertDatabaseCount('products', 1);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Produk Awal',
            'slug' => 'produk-awal',
            'stock' => 8,
        ]);
        $this->assertDatabaseMissing('products', [
            'name' => 'Produk Tidak Sah',
        ]);
        $this->assertDatabaseMissing('products', [
            'name' => 'Produk Diubah Editor',
        ]);
    }

    public function test_active_products_are_displayed_in_public_catalog(): void
    {
        $activeProduct = Product::factory()->available()->create([
            'name' => 'Beras Merah Organik',
            'slug' => 'beras-merah-organik',
            'category' => 'Tanaman Pangan',
            'description' => 'Beras merah organik dari lahan kampus.',
            'price' => 25000,
            'stock' => 20,
            'unit' => '5 kg',
        ]);

        Product::factory()->available()->create([
            'name' => 'Madu Hutan Asli',
            'slug' => 'madu-hutan-asli',
            'category' => 'Hasil Olahan',
            'price' => 85000,
            'stock' => 6,
            'unit' => '500 ml',
        ]);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Beras Merah Organik')
            ->assertSee('Madu Hutan Asli')
            ->assertSee('Rp 25.000')
            ->assertSee('Rp 85.000')
            ->assertSee(route('products.show', $activeProduct->slug), false);
    }

    public function test_active_product_detail_page_can_be_opened_from_catalog(): void
    {
        $product = Product::factory()->available()->create([
            'name' => 'Kopi Arabika Lereng',
            'slug' => 'kopi-arabika-lereng',
            'category' => 'Perkebunan',
            'description' => 'Kopi arabika yang ditanam di lereng bukit kampus.',
            'price' => 55000,
            'stock' => 9,
            'unit' => '250 gr',
            'status' => Product::STATUS_AVAILABLE,
        ]);

        $this->get(route('products.show', $product->slug))
            ->assertOk()
            ->assertSee('Kopi Arabika Lereng')
            ->assertSee('Rp 55.000')
            ->assertSee('250 gr')
            ->assertSee('9 unit');
    }

    public function test_guest_is_redirected_to_login_from_admin_area(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
        $this->get(route('admin.products.index'))->assertRedirect(route('login'));
        $this->get(route('admin.products.create'))->assertRedirect(route('login'));
        $this->get('/admin/pengguna')->assertRedirect(route('login'));
    }
}
