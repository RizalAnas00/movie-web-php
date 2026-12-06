<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class UserSeeder extends Seeder
{
    use SeedsInBulk;

    public function run(): void
    {
        User::query()->firstOrCreate(['email' => 'test@example.com'], [
            'name' => 'Test User',
            'password' => 'password',
            'email_verified_at' => now(),
        ]);

        $this->insertLazily('users', $this->users());
    }

    private function users(): iterable
    {
        for ($i = 0; $i < DatabaseSeeder::$counts['users']; $i++) {
            $created = $this->randomTime('-3 years');

            yield [
                ...Arr::except(User::factory()->raw(), ['two_factor_secret', 'two_factor_recovery_codes', 'two_factor_confirmed_at']),
                'created_at' => $created,
                'updated_at' => $created,
            ];
        }
    }
}
