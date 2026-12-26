<?php

namespace Database\Factories;

use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HeroSlide>
 */
class HeroSlideFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'badge' => fake()->randomElement(['Pendidikan Vokasi', 'Smart Farming', 'Unit Usaha Kampus']),
            'title' => rtrim(fake()->sentence(8), '.'),
            'description' => fake()->sentence(20),
            'image' => fake()->randomElement(['images/hero_pertanian.jpg', 'images/fasilitas_greenhouse.jpg']),
            'primary_label' => 'Eksplorasi Program Studi',
            'primary_url' => '/program-studi',
            'secondary_label' => 'Katalog Produk Kampus',
            'secondary_url' => '/produk',
            'sort_order' => fake()->numberBetween(0, 10),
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
