<?php

namespace Database\Factories;

use App\Models\Generic;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Generic>
 */
class GenericFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    
    public function definition(): array
{
    return [
        'name' => fake()->word(),
        'uses' => fake()->sentence(10),
        'benefits' => fake()->sentence(8),
        'side_effects' => fake()->sentence(6),
        'habit_forming' => fake()->boolean(),
        'dosage_form' => fake()->sentence(8),
        'image' => 'images/default.jpg',
    ];
}
}