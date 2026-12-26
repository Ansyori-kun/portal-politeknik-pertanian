<?php

namespace Database\Factories;

use App\Models\SiteLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SiteLink>
 */
class SiteLinkFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'label' => ucwords(fake()->unique()->words(2, true)),
            'url' => fake()->randomElement(['/profil', '/program-studi', '/fasilitas', '/berita', '/produk']),
            'type' => fake()->randomElement([
                SiteLink::TYPE_NAVIGATION,
                SiteLink::TYPE_CONTACT,
                SiteLink::TYPE_SOCIAL,
            ]),
            'icon' => fake()->optional()->randomElement(['link', 'mail', 'call', 'public']),
            'sort_order' => fake()->numberBetween(0, 20),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
