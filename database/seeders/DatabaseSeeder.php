<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * @var array<string, int>
     */
    public static array $counts = [
        'users' => 20_000,
        'movies' => 20_000,
        'people' => 30_000,
        'reviews' => 300_000,
        'favorites' => 300_000,
        'watchlist' => 200_000,
        'threads' => 20_000,
        'comments' => 300_000,
        'replies' => 150_000,
        'likes' => 600_000,
    ];

    public function run(): void
    {
        mt_srand(42);
        fake()->seed(42);

        $this->call([
            UserSeeder::class,
            CatalogSeeder::class,
            ActivitySeeder::class,
            DiscussionSeeder::class,
            LikeSeeder::class,
            CounterSeeder::class,
        ]);
    }
}
