<?php

namespace Database\Factories;

use App\Models\Thread;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Thread>
 */
class ThreadFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence();
        $created = fake()->dateTimeBetween('-2 years');

        return [
            'user_id' => User::factory(),
            'title' => $title,
            'slug' => Str::slug($title),
            'body' => fake()->paragraphs(fake()->numberBetween(1, 4), true),
            'is_pinned' => fake()->boolean(1),
            'is_locked' => fake()->boolean(2),
            'contains_spoilers' => fake()->boolean(15),
            'views_count' => fake()->numberBetween(0, 50_000),
            'last_activity_at' => $created,
            'created_at' => $created,
            'updated_at' => $created,
        ];
    }
}
