<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = rtrim(fake()->unique()->sentence(6), '.');
        $status = fake()->randomElement([Post::STATUS_PUBLISHED, Post::STATUS_PUBLISHED, Post::STATUS_DRAFT]);

        return [
            'user_id' => User::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(6)),
            'category' => fake()->randomElement(['Riset & Panen', 'Kemitraan', 'Prestasi']),
            'excerpt' => fake()->sentence(16),
            'body' => implode("\n\n", fake()->paragraphs(3)),
            'image' => fake()->randomElement([
                'images/berita_panen.jpg',
                'images/fasilitas_lab.jpg',
                'images/prodi_agribisnis.jpg',
            ]),
            'status' => $status,
            'published_at' => $status === Post::STATUS_PUBLISHED
                ? now()->subDays(fake()->numberBetween(1, 30))
                : null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now()->subDay(),
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Post::STATUS_DRAFT,
            'published_at' => null,
        ]);
    }
}
