<?php

namespace Tests\Feature;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RecipeTest extends TestCase
{
    use RefreshDatabase;

    public function test_recipe_belongs_to_user(): void
    {
        $user = User::factory()->create();
        $recipe = Recipe::factory()->create(['user_id' => $user->id]);

        $this->assertTrue($recipe->user->is($user));
    }

    public function test_cooking_time_cannot_be_negative(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/recipes', [
                'title' => 'Valid title',
                'text' => 'Valid text for recipe',
                'time' => -5,
                'difficulty' => 'Легкая',
                'img_path' => UploadedFile::fake()->image('pic.jpg'),
            ])
            ->assertSessionHasErrors('time');
    }
}