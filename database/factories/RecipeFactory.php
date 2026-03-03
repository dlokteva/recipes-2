<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class RecipeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        $difficulties = ['Легкая', 'Средняя', 'Сложная'];

        return [
            'title' => fake()->jobTitle(),
            'text' => fake()->sentence(40),
            'time' => random_int(10, 300),
            'difficulty' => fake()->randomElement($difficulties),
            'img_path' => 'images/placeholder.jpg',
            'user_id' => User::factory(),
        ];
    }
}
