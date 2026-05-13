<?php

namespace Database\Factories;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**

 */
class PharmacistFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
       return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'password' => bcrypt('123456'),

            'profile_image' => 'images/default.png',

            'pharmacy_name' => fake()->company(),
            'pharmacy_address' => fake()->address(),

            'license_number' => strtoupper(Str::random(10)),

            'is_verified' => fake()->boolean(),
        ];
    }
}