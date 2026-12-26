<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = ucwords(fake()->unique()->words(3, true));

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(5)),
            'category' => fake()->randomElement(['Hortikultura Presisi', 'Bioteknologi Tanaman', 'Mekanisasi & Drone', 'Praktik Lapangan']),
            'short_description' => fake()->sentence(6),
            'description' => fake()->sentence(18),
            'image' => fake()->randomElement([
                'images/fasilitas_greenhouse.jpg',
                'images/fasilitas_lab.jpg',
                'images/fasilitas_alsintan.jpg',
                'images/hero_pertanian.jpg',
            ]),
            'icon' => fake()->randomElement(['potted_plant', 'science', 'precision_manufacturing', 'agriculture']),
            'sort_order' => fake()->numberBetween(0, 20),
        ];
    }
}
