<?php

namespace Database\Factories;

use App\Models\Dispatch;
use App\Models\Dose;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Dispatch>
 */
class DispatchFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'dose_id' => Dose::inRandomOrder()->first()->id ?? Dose::factory(),
            'user_id' => User::inRandomOrder()->first()->id ?? User::factory(),

            'quantity' => fake()->numberBetween(1, 10),

            'dispatch_datetime' => fake()->dateTimeBetween('-1 month', '+1 month'),
        ];
    }
}