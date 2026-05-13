<?php

namespace Database\Factories;

use App\Models\Medicine;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Medicine>
 */
class MedicineFactory extends Factory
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
        'generic_name' => fake()->word(),
        'classification' => fake()->randomElement(['tablet', 'syrup', 'capsule']),
        'manufacturer' => fake()->company(),
        'price' => fake()->randomFloat(2, 1, 500),
        'stock' => fake()->numberBetween(1, 100),
        'expiry_date' => fake()->date(),
        'batch_no' => fake()->bothify('BATCH-####'),
    ];
}
}