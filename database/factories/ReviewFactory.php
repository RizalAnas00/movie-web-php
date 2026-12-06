<?php

namespace Database\Factories;

use App\Models\Movie;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    public function definition(): array
    {
        $created = fake()->dateTimeBetween('-2 years');
        $written = fake()->boolean(70);

        return [
            'user_id' => User::factory(),
            'movie_id' => Movie::factory(),
            'rating' => fake()->randomElement([3, 5, 6, 6, 7, 7, 7, 8, 8, 8, 9, 9, 10, 1, 2, 4]),
            'title' => $written ? fake()->sentence() : null,
            'body' => $written ? fake()->paragraphs(fake()->numberBetween(1, 3), true) : null,
            'contains_spoilers' => fake()->boolean(10),
            'created_at' => $created,
            'updated_at' => $created,
        ];
    }
}
