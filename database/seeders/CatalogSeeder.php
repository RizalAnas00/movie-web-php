<?php

namespace Database\Seeders;

use App\Models\Movie;
use App\Models\MovieImage;
use App\Models\Person;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    use SeedsInBulk;

    private const GENRES = [
        'Action', 'Adventure', 'Animation', 'Comedy', 'Crime', 'Documentary', 'Drama',
        'Family', 'Fantasy', 'History', 'Horror', 'Music', 'Mystery', 'Romance',
        'Science Fiction', 'Thriller', 'TV Movie', 'War', 'Western',
    ];

    private const CREW_JOBS = [
        ['writing', 'Screenplay'],
        ['writing', 'Story'],
        ['production', 'Producer'],
        ['production', 'Executive Producer'],
        ['camera', 'Director of Photography'],
        ['editing', 'Editor'],
        ['sound', 'Original Music Composer'],
        ['art', 'Production Design'],
        ['visual_effects', 'Visual Effects Supervisor'],
    ];

    private const IMAGE_SIZES = [
        'poster' => [2000, 3000],
        'backdrop' => [3840, 2160],
        'still' => [1920, 1080],
        'logo' => [800, 300],
    ];

    public function run(): void
    {
        $now = now();

        $this->insertLazily('genres', array_map(fn (string $name) => [
            'name' => $name,
            'slug' => Str::slug($name),
            'created_at' => $now,
            'updated_at' => $now,
        ], self::GENRES));

        $this->insertLazily('movies', $this->movies());
        $this->insertLazily('people', $this->people());

        $genreIds = $this->ids('genres');
        $movieIds = $this->ids('movies');
        $personIds = $this->ids('people');
        $userIds = $this->ids('users');

        $this->insertLazily('genre_movie', $this->movieGenres($genreIds, $movieIds));
        $this->insertLazily('movie_credits', $this->credits($movieIds, $personIds));
        $this->insertLazily('movie_images', $this->images($movieIds, $userIds));
    }

    private function movies(): iterable
    {
        for ($i = 0; $i < DatabaseSeeder::$counts['movies']; $i++) {
            $movie = Movie::factory()->raw();

            yield [
                ...$movie,
                'slug' => Str::slug($movie['title']).'-'.($i + 1),
                'imdb_id' => sprintf('tt%07d', $i + 1),
            ];
        }
    }

    private function people(): iterable
    {
        $now = now();

        for ($i = 0; $i < DatabaseSeeder::$counts['people']; $i++) {
            $person = Person::factory()->raw();

            yield [
                ...$person,
                'slug' => Str::slug($person['name']).'-'.($i + 1),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
    }

    private function movieGenres(array $genreIds, array $movieIds): iterable
    {
        foreach ($movieIds as $movieId) {
            foreach ((array) array_rand(array_flip($genreIds), mt_rand(1, 3)) as $genreId) {
                yield ['genre_id' => $genreId, 'movie_id' => $movieId];
            }
        }
    }

    private function credits(array $movieIds, array $personIds): iterable
    {
        $now = now();
        $credit = fn (int $movieId, string $department, ?string $character, ?string $job, int $order) => [
            'movie_id' => $movieId,
            'person_id' => $this->skewed($personIds),
            'department' => $department,
            'character_name' => $character,
            'job' => $job,
            'billing_order' => $order,
            'created_at' => $now,
            'updated_at' => $now,
        ];

        foreach ($movieIds as $movieId) {
            yield $credit($movieId, 'directing', null, 'Director', 0);

            $castSize = mt_rand(4, 12);

            for ($order = 0; $order < $castSize; $order++) {
                yield $credit($movieId, 'cast', fake()->firstName(), null, $order);
            }

            foreach ((array) array_rand(self::CREW_JOBS, mt_rand(3, 6)) as $index) {
                [$department, $job] = self::CREW_JOBS[$index];

                yield $credit($movieId, $department, null, $job, 0);
            }
        }
    }

    private function images(array $movieIds, array $userIds): iterable
    {
        $now = now();

        foreach ($movieIds as $movieId) {
            $counts = [
                'poster' => mt_rand(1, 3),
                'backdrop' => mt_rand(1, 4),
                'still' => mt_rand(0, 3),
                'logo' => mt_rand(0, 1),
            ];

            foreach ($counts as $type => $count) {
                for ($order = 0; $order < $count; $order++) {
                    [$width, $height] = self::IMAGE_SIZES[$type];
                    $logo = $type === 'logo';

                    yield [
                        ...MovieImage::factory()->raw(['movie_id' => $movieId]),
                        'uploaded_by' => mt_rand(1, 10) <= 3 ? $userIds[mt_rand(0, count($userIds) - 1)] : null,
                        'type' => $type,
                        'path' => 'movies/'.Str::random(24).($logo ? '.png' : '.jpg'),
                        'mime_type' => $logo ? 'image/png' : 'image/jpeg',
                        'width' => $width,
                        'height' => $height,
                        'is_primary' => $order === 0 && $type !== 'still',
                        'sort_order' => $order,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }
        }
    }
}
