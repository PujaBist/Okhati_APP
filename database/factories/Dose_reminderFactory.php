<?php

namespace Database\Factories;

use App\Models\Dose;
use App\Models\dose_reminder;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<dose_reminder>
 */
class Dose_reminderFactory extends Factory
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

            'start_time' => fake()->dateTimeBetween('-1 week', '+1 week'),

            'notification_time' => fake()->optional()->dateTimeBetween('now', '+1 day'),

            'repetition' => fake()->randomElement([
                'hourly',
                'daily',
                'weekly',
                '15_days',
                'monthly',
                null
            ]),
        ];

    }
}