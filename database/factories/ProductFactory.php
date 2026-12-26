<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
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
            'category' => fake()->randomElement(['Tanaman Pangan', 'Perkebunan', 'Hasil Olahan', 'Sarana Tani']),
            'description' => fake()->sentence(14),
            'price' => fake()->numberBetween(10, 250) * 1000,
            'stock' => fake()->numberBetween(1, 100),
            'unit' => fake()->randomElement(['5 kg', '250 gr', '500 ml', '10 kg', 'paket 2 kg', 'polybag']),
            'image' => fake()->randomElement([
                'images/produk_beras.jpg',
                'images/produk_kopi.jpg',
                'images/produk_madu.jpg',
                'images/produk_pupuk.jpg',
            ]),
            'status' => Product::STATUS_AVAILABLE,
        ];
    }

    public function available(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock' => fake()->numberBetween(1, 100),
            'status' => Product::STATUS_AVAILABLE,
        ]);
    }

    public function outOfStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock' => 0,
            'status' => Product::STATUS_OUT_OF_STOCK,
        ]);
    }
}
