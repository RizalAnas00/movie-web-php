<?php

namespace Database\Factories;

use App\Models\Movie;
use App\Models\MovieImage;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<MovieImage>
 */
class MovieImageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'movie_id' => Movie::factory(),
            'type' => 'poster',
            'path' => 'movies/'.Str::random(24).'.jpg',
            'width' => 2000,
            'height' => 3000,
            'size_bytes' => fake()->numberBetween(150_000, 2_500_000),
            'mime_type' => 'image/jpeg',
        ];
    }
}
