<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\UserLinkage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserLinkage>
 */
class UserLinkageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    { return [
            'master_id' => User::inRandomOrder()->first()->id ?? User::factory(),
            'slave_id' => User::inRandomOrder()->first()->id ?? User::factory(),

            'relation_type' => fake()->randomElement([
                'doctor-patient',
                'admin-user',
                'manager-staff',
            ]),

            'is_active' => fake()->boolean(),
        ];
    }
}