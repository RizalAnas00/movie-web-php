<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Thread;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DiscussionSeeder extends Seeder
{
    use SeedsInBulk;

    private array $userIds;

    public function run(): void
    {
        $this->userIds = $this->ids('users');
        $movieIds = $this->ids('movies');

        $this->insertLazily('threads', $this->threads());

        $threads = DB::table('threads')->orderBy('id')->get(['id', 'created_at'])->all();

        $this->insertLazily('movie_thread', $this->movieThreads($threads, $movieIds));
        $this->insertLazily('comments', $this->comments($threads));

        $parents = DB::table('comments')->whereNull('parent_id')->orderBy('id')->get(['id', 'thread_id', 'created_at'])->all();

        $this->insertLazily('comments', $this->replies($parents));
    }

    private function threads(): iterable
    {
        for ($i = 0; $i < DatabaseSeeder::$counts['threads']; $i++) {
            yield Thread::factory()->raw(['user_id' => $this->randomUser()]);
        }
    }

    private function movieThreads(array $threads, array $movieIds): iterable
    {
        foreach ($threads as $thread) {
            if (mt_rand(1, 10) <= 2) {
                continue;
            }

            $linked = [];
            $links = mt_rand(1, 3);

            for ($i = 0; $i < $links; $i++) {
                $movieId = $this->skewed($movieIds);

                if (! isset($linked[$movieId])) {
                    $linked[$movieId] = true;

                    yield ['movie_id' => $movieId, 'thread_id' => $thread->id];
                }
            }
        }
    }

    private function comments(array $threads): iterable
    {
        for ($i = 0; $i < DatabaseSeeder::$counts['comments']; $i++) {
            $thread = $this->skewed($threads);

            yield $this->comment($thread->id, null, $thread->created_at, 'now');
        }
    }

    private function replies(array $parents): iterable
    {
        for ($i = 0; $i < DatabaseSeeder::$counts['replies']; $i++) {
            $parent = $this->skewed($parents);
            $before = min(strtotime($parent->created_at.' +7 days'), time());

            yield $this->comment($parent->thread_id, $parent->id, $parent->created_at, date('Y-m-d H:i:s', $before));
        }
    }

    private function comment(int $threadId, ?int $parentId, string $after, string $before): array
    {
        $created = $this->randomTime($after, $before);

        return [
            ...Comment::factory()->raw(['thread_id' => $threadId, 'user_id' => $this->randomUser()]),
            'parent_id' => $parentId,
            'edited_at' => fake()->boolean(5) ? date('Y-m-d H:i:s', strtotime($created) + mt_rand(1, 120) * 60) : null,
            'deleted_at' => fake()->boolean(2) ? date('Y-m-d H:i:s', strtotime($created) + 86_400) : null,
            'created_at' => $created,
            'updated_at' => $created,
        ];
    }

    private function randomUser(): int
    {
        return $this->userIds[mt_rand(0, count($this->userIds) - 1)];
    }
}
