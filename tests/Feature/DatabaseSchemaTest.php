<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Tests\TestCase;

class DatabaseSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_required_tables_and_product_columns_exist(): void
    {
        $tables = [
            'users',
            'posts',
            'announcements',
            'pages',
            'study_programs',
            'facilities',
            'hero_slides',
            'testimonials',
            'site_links',
            'products',
        ];

        foreach ($tables as $table) {
            $this->assertTrue(Schema::hasTable($table), "Tabel {$table} tidak ditemukan.");
        }

        $productColumns = Schema::getColumnListing('products');
        sort($productColumns);

        $expected = [
            'id',
            'name',
            'slug',
            'category',
            'description',
            'price',
            'stock',
            'unit',
            'image',
            'status',
            'created_at',
            'updated_at',
        ];
        sort($expected);

        $this->assertSame($expected, $productColumns);
        $this->assertTrue(Schema::hasColumn('users', 'role'));
    }

    public function test_slug_is_unique_on_slug_tables(): void
    {
        Product::factory()->create(['slug' => 'slug-duplikat']);

        $this->expectException(UniqueConstraintViolationException::class);

        Product::factory()->create(['slug' => 'slug-duplikat']);
    }

    public function test_deleting_author_keeps_posts_and_announcements_with_null_user(): void
    {
        $author = User::factory()->admin()->create();
        $post = Post::factory()->for($author)->create();
        $announcement = Announcement::factory()->for($author)->create();

        $author->delete();

        $this->assertNull($post->fresh()->user_id);
        $this->assertNull($announcement->fresh()->user_id);
        $this->assertNotNull($post->fresh());
        $this->assertNotNull($announcement->fresh());
    }

    public function test_eloquent_relations_between_users_posts_and_announcements(): void
    {
        $author = User::factory()->editor()->create();
        $post = Post::factory()->for($author)->published()->create();
        $announcement = Announcement::factory()->for($author)->published()->create();

        $this->assertTrue($author->isEditor());
        $this->assertFalse($author->isAdmin());
        $this->assertTrue($author->posts()->whereKey($post->id)->exists());
        $this->assertTrue($author->announcements()->whereKey($announcement->id)->exists());
        $this->assertTrue($post->user->is($author));
        $this->assertTrue($announcement->user->is($author));
        $this->assertSame(Post::STATUS_PUBLISHED, $post->status);
        $this->assertNotNull($post->published_at);
    }

    public function test_product_factory_states_and_availability_helper(): void
    {
        $available = Product::factory()->available()->create();
        $empty = Product::factory()->outOfStock()->create();

        $this->assertTrue($available->isAvailable());
        $this->assertFalse($empty->isAvailable());
        $this->assertSame(Product::STATUS_OUT_OF_STOCK, $empty->status);
        $this->assertSame(0, $empty->stock);
        $this->assertSame(1, Product::query()->available()->count());
    }

    public function test_factories_create_records_for_every_model(): void
    {
        $this->assertDatabaseCount('pages', 0);
        Page::factory()->create();
        HeroSlide::factory()->create();
        StudyProgram::factory()->featured()->create();
        Facility::factory()->create();
        Testimonial::factory()->inactive()->create();
        SiteLink::factory()->inactive()->create();
        Product::factory()->create();

        $this->assertDatabaseCount('pages', 1);
        $this->assertDatabaseCount('hero_slides', 1);
        $this->assertDatabaseCount('study_programs', 1);
        $this->assertDatabaseCount('facilities', 1);
        $this->assertDatabaseCount('testimonials', 1);
        $this->assertDatabaseCount('site_links', 1);
        $this->assertDatabaseCount('products', 1);
        $this->assertTrue(StudyProgram::query()->featured()->first()->is_featured);
        $this->assertFalse(Testimonial::query()->first()->is_active);
        $this->assertFalse(SiteLink::query()->first()->is_active);
        $this->assertSame(['navigation', 'contact', 'social'], [
            SiteLink::TYPE_NAVIGATION,
            SiteLink::TYPE_CONTACT,
            SiteLink::TYPE_SOCIAL,
        ]);
    }

    public function test_factory_and_seeder_hash_passwords(): void
    {
        $user = User::factory()->create();
        $this->assertNotSame('password', $user->password);
        $this->assertTrue(Hash::check('password', $user->password));

        config()->set('portal.admin.email', 'admin@example.test');
        config()->set('portal.admin.password', 'RahasiaAdmin123!');
        app(UserSeeder::class)->run();

        $admin = User::query()->where('email', 'admin@example.test')->firstOrFail();
        $this->assertNotSame('RahasiaAdmin123!', $admin->password);
        $this->assertTrue(Hash::check('RahasiaAdmin123!', $admin->password));
    }

    public function test_user_seeder_fails_without_admin_credentials(): void
    {
        config()->set('portal.admin.email', null);
        config()->set('portal.admin.password', null);

        $this->expectException(RuntimeException::class);

        app(UserSeeder::class)->run();
    }

    public function test_database_seeder_populates_all_tables_idempotently(): void
    {
        config()->set('portal.admin.name', 'Administrator Portal');
        config()->set('portal.admin.email', 'admin@poltani-nusantara.ac.id');
        config()->set('portal.admin.password', 'RahasiaAdmin123!');

        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('pages', 1);
        $this->assertDatabaseCount('hero_slides', 3);
        $this->assertDatabaseCount('study_programs', 6);
        $this->assertDatabaseCount('facilities', 4);
        $this->assertDatabaseCount('posts', 6);
        $this->assertDatabaseCount('announcements', 4);
        $this->assertDatabaseCount('testimonials', 2);
        $this->assertDatabaseCount('site_links', 10);
        $this->assertDatabaseCount('products', 6);

        $admin = User::query()->firstOrFail();
        $this->assertSame('admin@poltani-nusantara.ac.id', $admin->email);
        $this->assertTrue($admin->isAdmin());
        $this->assertNotSame('RahasiaAdmin123!', $admin->password);
        $this->assertTrue(Hash::check('RahasiaAdmin123!', $admin->password));

        $this->assertSame(6, Post::query()->published()->count());
        $this->assertSame(4, Announcement::query()->published()->count());
        $this->assertSame(1, Product::query()->where('status', Product::STATUS_OUT_OF_STOCK)->count());
        $this->assertSame(5, Product::query()->available()->count());
        $this->assertDatabaseHas('products', [
            'slug' => 'beras-organik-pandan-wangi',
            'price' => '85000.00',
            'stock' => 48,
            'unit' => '5 kg',
            'status' => 'Tersedia',
        ]);
    }
}
