<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class UserShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_page_shows_the_user(): void
    {
        $user = User::factory()->create();

        $this->get(route('users.show', $user))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('users/show')
                ->where('user.id', $user->id)
                ->where('user.name', $user->name)
                ->where('user.email', $user->email)
            );
    }

    public function test_missing_user_returns_not_found(): void
    {
        $this->get('/users/999')->assertNotFound();
    }
}
