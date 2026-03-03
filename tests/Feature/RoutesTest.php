<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_protected_routes(): void
    {
        $this->get('/recipes/create')->assertRedirect('/login');
        $this->post('/logout')->assertRedirect('/login');
    }

    public function test_authenticated_users_can_access_protected_routes(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/recipes/create')
            ->assertOk();
    }
}