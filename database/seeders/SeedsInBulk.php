<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;

trait SeedsInBulk
{
    protected function insertLazily(string $table, iterable $rows): void
    {
        $batch = [];
        $size = null;

        foreach ($rows as $row) {
            $batch[] = $row;
            $size ??= intdiv(60_000, count($row));

            if (count($batch) >= $size) {
                DB::table($table)->insert($batch);
                $batch = [];
            }
        }

        if ($batch !== []) {
            DB::table($table)->insert($batch);
        }
    }

    /**
     * @return list<int>
     */
    protected function ids(string $table): array
    {
        return DB::table($table)->orderBy('id')->pluck('id')->all();
    }

    protected function skewed(array $items): mixed
    {
        $random = mt_rand() / (mt_getrandmax() + 1);

        return $items[(int) floor($random ** 2.5 * count($items))];
    }

    /**
     * @return iterable<array{int, int}>
     */
    protected function uniquePairs(int $count, array $as, array $bs): iterable
    {
        $seen = [];

        while (count($seen) < $count) {
            $a = $as[mt_rand(0, count($as) - 1)];
            $b = $this->skewed($bs);

            if (isset($seen["$a:$b"])) {
                continue;
            }

            $seen["$a:$b"] = true;

            yield [$a, $b];
        }
    }

    protected function randomTime(string $from, string $to = 'now'): string
    {
        return fake()->dateTimeBetween($from, $to)->format('Y-m-d H:i:s');
    }
}
