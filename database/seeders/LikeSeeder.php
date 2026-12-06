<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class LikeSeeder extends Seeder
{
    use SeedsInBulk;

    private const SHARES = [
        'review' => ['reviews', 40],
        'thread' => ['threads', 10],
        'comment' => ['comments', 50],
    ];

    public function run(): void
    {
        $userIds = $this->ids('users');

        foreach (self::SHARES as $type => [$table, $percent]) {
            $this->insertLazily('likes', $this->likes($type, $userIds, $this->ids($table), intdiv(DatabaseSeeder::$counts['likes'] * $percent, 100)));
        }
    }

    private function likes(string $type, array $userIds, array $targetIds, int $count): iterable
    {
        foreach ($this->uniquePairs($count, $userIds, $targetIds) as [$userId, $targetId]) {
            yield [
                'user_id' => $userId,
                'likeable_type' => $type,
                'likeable_id' => $targetId,
                'created_at' => $this->randomTime('-1 year'),
            ];
        }
    }
}
