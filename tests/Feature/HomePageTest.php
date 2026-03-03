<?php

namespace Tests\Feature;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_redirect_from_root_to_recipes(): void
    {
        $this->get('/')->assertRedirect('/recipes');
    }

    public function test_recipes_page_shows_6_recipes(): void
    {
        $user = User::factory()->create();
        Recipe::factory()->count(7)->create(['user_id' => $user->id]);

        $response = $this->get('/recipes');
        $response->assertOk();

        $response->assertViewHas('recipes', function ($recipes) {
            return $recipes->count() === 6;
        });
    }

    public function test_sorting_oldest_first_works(): void
    {
        $user = User::factory()->create();

        Recipe::factory()->create([
            'user_id' => $user->id,
            'title' => 'OLD',
            'created_at' => now()->subDays(2),
        ]);

        Recipe::factory()->create([
            'user_id' => $user->id,
            'title' => 'NEW',
            'created_at' => now()->subDay(),
        ]);

        $this->get('/recipes?sorting=old')
            ->assertOk()
            ->assertSeeInOrder(['OLD', 'NEW']);
    }

    public function test_guests_do_not_see_create_recipe_button(): void
    {
        $this->get('/recipes')
            ->assertOk()
            ->assertDontSee('Создать рецепт');
    }
}