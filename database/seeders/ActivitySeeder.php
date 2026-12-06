<?php

namespace Database\Seeders;

use App\Models\Review;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    use SeedsInBulk;

    public function run(): void
    {
        $userIds = $this->ids('users');
        $movieIds = $this->ids('movies');

        $this->insertLazily('reviews', $this->reviews($userIds, $movieIds));
        $this->insertLazily('favorites', $this->favorites($userIds, $movieIds));
        $this->insertLazily('watchlist_items', $this->watchlist($userIds, $movieIds));
    }

    private function reviews(array $userIds, array $movieIds): iterable
    {
        foreach ($this->uniquePairs(DatabaseSeeder::$counts['reviews'], $userIds, $movieIds) as [$userId, $movieId]) {
            $review = Review::factory()->raw(['user_id' => $userId, 'movie_id' => $movieId]);

            yield [
                ...$review,
                'deleted_at' => fake()->boolean(2) ? fake()->dateTimeBetween($review['created_at']) : null,
            ];
        }
    }

    private function favorites(array $userIds, array $movieIds): iterable
    {
        foreach ($this->uniquePairs(DatabaseSeeder::$counts['favorites'], $userIds, $movieIds) as [$userId, $movieId]) {
            yield [
                'user_id' => $userId,
                'movie_id' => $movieId,
                'created_at' => $this->randomTime('-2 years'),
            ];
        }
    }

    private function watchlist(array $userIds, array $movieIds): iterable
    {
        foreach ($this->uniquePairs(DatabaseSeeder::$counts['watchlist'], $userIds, $movieIds) as [$userId, $movieId]) {
            $created = $this->randomTime('-1 year');

            yield [
                'user_id' => $userId,
                'movie_id' => $movieId,
                'note' => fake()->boolean(10) ? fake()->sentence() : null,
                'watched_at' => fake()->boolean(40) ? $this->randomTime($created) : null,
                'created_at' => $created,
            ];
        }
    }
}
