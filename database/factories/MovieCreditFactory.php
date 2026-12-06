<?php

namespace Database\Factories;

use App\Models\Movie;
use App\Models\MovieCredit;
use App\Models\Person;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MovieCredit>
 */
class MovieCreditFactory extends Factory
{
    public function definition(): array
    {
        return [
            'movie_id' => Movie::factory(),
            'person_id' => Person::factory(),
            'department' => 'cast',
            'character_name' => fake()->firstName(),
        ];
    }
}
