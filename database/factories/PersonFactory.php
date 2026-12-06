<?php

namespace Database\Factories;

use App\Models\Person;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Person>
 */
class PersonFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->name();

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1, 99_999_999),
            'biography' => fake()->boolean(60) ? fake()->paragraphs(2, true) : null,
            'birth_date' => fake()->dateTimeBetween('-90 years')->format('Y-m-d'),
            'place_of_birth' => fake()->city().', '.fake()->country(),
            'profile_path' => 'people/'.Str::random(24).'.jpg',
            'popularity' => fake()->randomFloat(3, 0, 100),
        ];
    }
}
