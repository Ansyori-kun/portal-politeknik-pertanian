<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Testimonial>
 */
class TestimonialFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->name();

        return [
            'name' => $name,
            'role' => fake()->randomElement(['Alumni D4 Pengelolaan Perkebunan', 'Kepala Divisi Riset & Mutu']),
            'quote' => fake()->sentence(20),
            'initials' => Str::upper(Str::substr(Str::before($name, ' '), 0, 1).Str::substr(Str::after($name, ' '), 0, 1)),
            'image' => null,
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
