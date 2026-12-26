<?php

namespace Database\Factories;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Announcement>
 */
class AnnouncementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = rtrim(fake()->unique()->sentence(6), '.');
        $status = fake()->randomElement([
            Announcement::STATUS_PUBLISHED,
            Announcement::STATUS_PUBLISHED,
            Announcement::STATUS_DRAFT,
        ]);

        return [
            'user_id' => User::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(6)),
            'category' => fake()->randomElement(['Akademik', 'Beasiswa', 'Penelitian']),
            'excerpt' => fake()->sentence(16),
            'body' => implode("\n\n", fake()->paragraphs(3)),
            'status' => $status,
            'published_at' => $status === Announcement::STATUS_PUBLISHED
                ? now()->subDays(fake()->numberBetween(1, 30))
                : null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Announcement::STATUS_PUBLISHED,
            'published_at' => now()->subDay(),
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Announcement::STATUS_DRAFT,
            'published_at' => null,
        ]);
    }
}
