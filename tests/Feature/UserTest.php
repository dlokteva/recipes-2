<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_cannot_create_two_users_with_same_email(): void
    {
        User::factory()->create(['email' => 'same@example.com']);

        $this->post('/register', [
            'name' => 'Another',
            'email' => 'same@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('email');

        $this->assertSame(1, User::where('email', 'same@example.com')->count());
    }
}