<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeds_a_scaled_down_benchmark_dataset(): void
    {
        $original = DatabaseSeeder::$counts;
        DatabaseSeeder::$counts = [
            'users' => 20,
            'movies' => 10,
            'people' => 15,
            'reviews' => 40,
            'favorites' => 40,
            'watchlist' => 30,
            'threads' => 8,
            'comments' => 40,
            'replies' => 20,
            'likes' => 60,
        ];

        try {
            $this->seed(DatabaseSeeder::class);
        } finally {
            DatabaseSeeder::$counts = $original;
        }

        $this->assertDatabaseCount('users', 21);
        $this->assertDatabaseCount('genres', 19);
        $this->assertDatabaseCount('movies', 10);
        $this->assertDatabaseCount('people', 15);
        $this->assertDatabaseCount('reviews', 40);
        $this->assertDatabaseCount('favorites', 40);
        $this->assertDatabaseCount('watchlist_items', 30);
        $this->assertDatabaseCount('threads', 8);
        $this->assertDatabaseCount('comments', 60);
        $this->assertDatabaseCount('likes', 60);

        $this->assertSame(
            DB::table('reviews')->whereNull('deleted_at')->count(),
            (int) DB::table('movies')->sum('ratings_count'),
        );
    }
}
