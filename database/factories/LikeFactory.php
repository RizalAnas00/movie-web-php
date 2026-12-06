<?php

namespace Database\Factories;

use App\Models\Like;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Like>
 */
class LikeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'likeable_type' => 'review',
            'likeable_id' => Review::factory(),
            'created_at' => fake()->dateTimeBetween('-1 year'),
        ];
    }
}
