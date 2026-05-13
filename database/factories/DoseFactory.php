<?php

namespace Database\Factories;

use App\Models\Dose;
use App\Models\Medicine;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Dose>
 */
class DoseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::inRandomOrder()->first()->id ?? User::factory(),
            'medicine_id' => Medicine::inRandomOrder()->first()->id ?? Medicine::factory(),

            'frequency' => fake()->randomElement([
                'hourly',
                'daily',
                'weekly',
                '15_days',
                'monthly',
                'custom'
            ]),

            'stock' => fake()->numberBetween(1, 50),
            'reminder' => fake()->boolean(),
            'start_datetime' => fake()->dateTimeBetween('-1 month', '+1 month'),
            'strict_mode' => fake()->boolean(),
        ];
    }
}