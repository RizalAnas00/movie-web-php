<?php

namespace Database\Factories;

use App\Models\Movie;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Movie>
 */
class MovieFactory extends Factory
{
    public function definition(): array
    {
        $title = Str::title(fake()->words(fake()->numberBetween(1, 4), true));
        $created = fake()->dateTimeBetween('-3 years');

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1, 99_999_999),
            'tagline' => fake()->sentence(),
            'overview' => fake()->paragraph(),
            'release_date' => fake()->dateTimeBetween('-60 years')->format('Y-m-d'),
            'runtime_minutes' => fake()->numberBetween(75, 190),
            'original_language' => fake()->randomElement(['en', 'en', 'en', 'en', 'fr', 'es', 'ja', 'ko', 'de', 'hi', 'id']),
            'certification' => fake()->randomElement(['G', 'PG', 'PG-13', 'R', 'NC-17']),
            'budget' => fake()->numberBetween(1, 300) * 1_000_000,
            'revenue' => fake()->numberBetween(0, 1_500) * 1_000_000,
            'status' => fake()->randomElement(['released', 'released', 'released', 'released', 'post_production', 'in_production', 'planned']),
            'created_at' => $created,
            'updated_at' => $created,
        ];
    }
}
