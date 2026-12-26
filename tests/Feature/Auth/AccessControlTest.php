<?php

namespace Tests\Feature\Auth;

use App\Models\Announcement;
use App\Models\Post;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $editor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create(['name' => 'Admin Utama']);
        $this->editor = User::factory()->editor()->create(['name' => 'Editor Konten']);
    }

    public function test_admin_can_access_every_admin_module(): void
    {
        Post::factory()->for($this->admin)->published()->create(['title' => 'Berita Uji Admin']);
        Announcement::factory()->for($this->admin)->published()->create(['title' => 'Pengumuman Uji Admin']);
        Product::factory()->create(['name' => 'Produk Uji Admin']);
        User::factory()->create(['name' => 'Pengguna Uji Admin']);

        $this->actingAs($this->admin)->get('/admin')->assertOk()->assertSee('Admin Utama');

        $this->actingAs($this->admin)->get('/admin/berita')->assertOk()->assertSee('Berita Uji Admin');
        $this->actingAs($this->admin)->get('/admin/pengumuman')->assertOk()->assertSee('Pengumuman Uji Admin');
        $this->actingAs($this->admin)->get('/admin/produk')->assertOk()->assertSee('Produk Uji Admin');
        $this->actingAs($this->admin)->get('/admin/pengguna')->assertOk()->assertSee('Pengguna Uji Admin');
    }

    public function test_editor_can_access_dashboard_news_and_announcements(): void
    {
        Post::factory()->for($this->editor)->published()->create(['title' => 'Berita Uji Editor']);
        Announcement::factory()->for($this->editor)->published()->create(['title' => 'Pengumuman Uji Editor']);

        $this->actingAs($this->editor)->get('/admin')->assertOk()
            ->assertSee('Editor Konten')
            ->assertSee('Anda dapat mengelola berita dan pengumuman.')
            ->assertDontSee(route('admin.users.index'), false)
            ->assertDontSee(route('admin.products.index'), false);

        $this->actingAs($this->editor)->get('/admin/berita')->assertOk()->assertSee('Berita Uji Editor');
        $this->actingAs($this->editor)->get('/admin/pengumuman')->assertOk()->assertSee('Pengumuman Uji Editor');
    }

    public function test_editor_gets_403_on_user_management(): void
    {
        $response = $this->actingAs($this->editor)->get('/admin/pengguna');

        $response->assertForbidden();
        $response->assertDontSee('Manajemen Pengguna');
    }

    public function test_editor_gets_403_on_product_management(): void
    {
        $this->actingAs($this->editor)->get('/admin/produk')->assertForbidden();
    }

    public function test_product_policy_only_allows_admin(): void
    {
        $product = Product::factory()->create();

        foreach (['viewAny', 'view', 'create', 'update', 'delete'] as $ability) {
            $this->assertTrue(
                Gate::forUser($this->admin)->allows($ability, $ability === 'viewAny' || $ability === 'create' ? Product::class : $product),
                "Admin seharusnya diizinkan {$ability} produk."
            );
            $this->assertFalse(
                Gate::forUser($this->editor)->allows($ability, $ability === 'viewAny' || $ability === 'create' ? Product::class : $product),
                "Editor tidak boleh diizinkan {$ability} produk."
            );
        }
    }

    public function test_user_policy_only_allows_admin(): void
    {
        $target = User::factory()->create();

        foreach (['viewAny', 'view', 'create', 'update', 'delete'] as $ability) {
            $argument = $ability === 'viewAny' || $ability === 'create' ? User::class : $target;

            $this->assertTrue(
                Gate::forUser($this->admin)->allows($ability, $argument),
                "Admin seharusnya diizinkan {$ability} pengguna."
            );
            $this->assertFalse(
                Gate::forUser($this->editor)->allows($ability, $argument),
                "Editor tidak boleh diizinkan {$ability} pengguna."
            );
        }
    }

    public function test_post_and_announcement_policies_allow_admin_and_editor(): void
    {
        $post = Post::factory()->for($this->admin)->create();
        $announcement = Announcement::factory()->for($this->admin)->create();

        foreach ([$this->admin, $this->editor] as $user) {
            foreach (['viewAny', 'create'] as $ability) {
                $this->assertTrue(Gate::forUser($user)->allows($ability, Post::class));
                $this->assertTrue(Gate::forUser($user)->allows($ability, Announcement::class));
            }

            foreach (['view', 'update', 'delete'] as $ability) {
                $this->assertTrue(Gate::forUser($user)->allows($ability, $post));
                $this->assertTrue(Gate::forUser($user)->allows($ability, $announcement));
            }
        }
    }

    public function test_role_middleware_returns_403_for_unauthorized_role(): void
    {
        $this->assertTrue(
            Gate::forUser($this->admin)->allows('viewAny', User::class),
            'Admin harus lolos policy pengguna.'
        );

        // Rute dengan middleware role:admin menolak editor walau sudah login.
        $this->actingAs($this->editor)->get('/admin/pengguna')->assertForbidden();

        // Rute dengan middleware role:admin,editor menerima keduanya.
        $this->actingAs($this->admin)->get('/admin/berita')->assertOk();
        $this->actingAs($this->editor)->get('/admin/berita')->assertOk();
    }

    public function test_editor_login_does_not_grant_admin_pages(): void
    {
        $this->post('/login', [
            'email' => $this->editor->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard', absolute: false));

        $this->get('/admin')->assertOk();
        $this->get('/admin/pengguna')->assertForbidden();
        $this->get('/admin/produk')->assertForbidden();

        $this->post('/logout')->assertRedirect(route('home'));

        $this->get('/admin/pengguna')->assertRedirect(route('login'));
    }

    public function test_editor_does_not_see_admin_links_in_dashboard(): void
    {
        $html = $this->actingAs($this->editor)->get('/admin')->getContent();

        $this->assertStringNotContainsString('/admin/pengguna', $html);
        $this->assertStringNotContainsString('/admin/produk', $html);
        $this->assertStringContainsString('/admin/berita', $html);
        $this->assertStringContainsString('/admin/pengumuman', $html);
    }
}
