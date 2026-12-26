<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = ucwords(fake()->unique()->words(2, true));
        $degree = fake()->randomElement([StudyProgram::DEGREE_D3, StudyProgram::DEGREE_D4]);

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(5)),
            'degree' => $degree,
            'accreditation' => fake()->randomElement(['Unggul', 'Baik Sekali']),
            'duration_semesters' => $degree === StudyProgram::DEGREE_D3 ? 6 : 8,
            'description' => fake()->sentence(18),
            'image' => fake()->randomElement([
                'images/prodi_pangan.jpg',
                'images/prodi_perkebunan.jpg',
                'images/prodi_agribisnis.jpg',
            ]),
            'icon' => fake()->randomElement(['grass', 'forest', 'storefront', 'potted_plant', 'biotech']),
            'is_featured' => fake()->boolean(50),
            'sort_order' => fake()->numberBetween(0, 20),
        ];
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }
}
