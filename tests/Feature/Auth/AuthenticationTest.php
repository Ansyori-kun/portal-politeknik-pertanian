<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_displayed_for_guests(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('Masuk ke Dashboard');
        $response->assertSee('name="email"', false);
        $response->assertSee('name="password"', false);
        $response->assertSee('name="_token"', false);
    }

    public function test_admin_can_login_and_is_redirected_to_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.test',
            'password' => 'RahasiaAdmin123!',
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@example.test',
            'password' => 'RahasiaAdmin123!',
        ]);

        $response->assertRedirect(route('admin.dashboard', absolute: false));
        $this->assertAuthenticatedAs($admin);
        $this->get('/admin')->assertOk()->assertSee($admin->name);
    }

    public function test_editor_can_login_and_is_redirected_to_dashboard(): void
    {
        $editor = User::factory()->editor()->create([
            'email' => 'editor@example.test',
            'password' => 'RahasiaEditor123!',
        ]);

        $response = $this->post('/login', [
            'email' => 'editor@example.test',
            'password' => 'RahasiaEditor123!',
        ]);

        $response->assertRedirect(route('admin.dashboard', absolute: false));
        $this->assertAuthenticatedAs($editor);
        $this->get('/admin')->assertOk()->assertSee('Anda dapat mengelola berita dan pengumuman.');
    }

    public function test_login_is_case_insensitive_for_email(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.test',
            'password' => 'RahasiaAdmin123!',
        ]);

        $this->post('/login', [
            'email' => '  ADMIN@Example.Test ',
            'password' => 'RahasiaAdmin123!',
        ])->assertRedirect(route('admin.dashboard', absolute: false));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->admin()->create([
            'email' => 'admin@example.test',
            'password' => 'RahasiaAdmin123!',
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'admin@example.test',
            'password' => 'password-salah',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_fails_for_unknown_email(): void
    {
        $this->from('/login')->post('/login', [
            'email' => 'tidak-ada@example.test',
            'password' => 'RahasiaAdmin123!',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_requires_valid_email_and_password(): void
    {
        $this->from('/login')->post('/login', [
            'email' => 'bukan-email',
            'password' => '',
        ])->assertRedirect('/login')->assertSessionHasErrors(['email', 'password']);

        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.test',
            'password' => 'RahasiaAdmin123!',
        ]);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->from('/login')->post('/login', [
                'email' => 'admin@example.test',
                'password' => 'password-salah',
            ])->assertRedirect('/login')->assertSessionHasErrors('email');
        }

        $this->assertGuest();

        // Percobaan ke-6 dengan password benar pun ditolak selama terkunci.
        $response = $this->from('/login')->post('/login', [
            'email' => 'admin@example.test',
            'password' => 'RahasiaAdmin123!',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString(
            'Terlalu banyak percobaan login',
            (string) session('errors')->first('email')
        );
        $this->assertGuest();
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_rate_limit_is_per_email_and_ip_and_cleared_after_success(): void
    {
        User::factory()->admin()->create([
            'email' => 'admin@example.test',
            'password' => 'RahasiaAdmin123!',
        ]);
        $editor = User::factory()->editor()->create([
            'email' => 'editor@example.test',
            'password' => 'RahasiaEditor123!',
        ]);

        for ($attempt = 1; $attempt <= 4; $attempt++) {
            $this->from('/login')->post('/login', [
                'email' => 'admin@example.test',
                'password' => 'password-salah',
            ]);
        }

        // Login benar sebelum batas tercapai berhasil dan mengosongkan penghitung.
        $this->post('/login', [
            'email' => 'admin@example.test',
            'password' => 'RahasiaAdmin123!',
        ])->assertRedirect(route('admin.dashboard', absolute: false));

        $this->post('/logout');

        // Email lain dari IP yang sama tetap dapat login.
        $this->post('/login', [
            'email' => 'editor@example.test',
            'password' => 'RahasiaEditor123!',
        ])->assertRedirect(route('admin.dashboard', absolute: false));

        $this->assertAuthenticatedAs($editor);
    }

    public function test_authenticated_user_is_redirected_away_from_login_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/login')
            ->assertRedirect(route('admin.dashboard', absolute: false));
    }

    public function test_authenticated_user_cannot_post_login_again(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard', absolute: false));
    }

    public function test_users_can_logout(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post('/logout');

        $response->assertRedirect(route('home'));
        $this->assertGuest();

        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_guest_cannot_logout(): void
    {
        $this->post('/logout')->assertRedirect(route('login'));
    }

    public function test_guest_is_redirected_to_login_from_admin_area(): void
    {
        foreach (['/admin', '/admin/berita', '/admin/pengumuman', '/admin/produk', '/admin/pengguna'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_public_registration_is_not_available(): void
    {
        $this->assertFalse(Route::has('register'));
        $this->assertFalse(Route::has('register.store'));

        $this->get('/register')->assertNotFound();
        $this->post('/register', [
            'name' => 'Penyusup',
            'email' => 'penyusup@example.test',
            'password' => 'Rahasia123!',
            'password_confirmation' => 'Rahasia123!',
        ])->assertNotFound();

        $this->assertDatabaseMissing('users', ['email' => 'penyusup@example.test']);
    }

    public function test_public_portal_remains_accessible_without_login(): void
    {
        $this->get('/')->assertOk();
        $this->get('/produk')->assertOk();
        $this->get('/berita')->assertOk();
        $this->get('/login')->assertOk()->assertDontSee('Daftar Akun');
    }
}
