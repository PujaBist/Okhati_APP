<?php

namespace Database\Seeders;

use App\Models\Generic;
use Illuminate\Database\Seeder;

class GenericSeeder extends Seeder
{
    public function run(): void
    {
        /* Generic::create([
            'name' => 'Aspirin',
            'uses' => 'Acidity / heartburn, Acid reflux (GERD), Stomach ulcers',
            'benefits' => 'Heals stomach ulcers, Reduces acid production',
            'side_effects' => 'Headache, Nausea, Stomach pain',
            'habit_forming' => true,
            'dosage_form' => 'Tablet (20 mg, 40 mg), Capsule, Injection (hospital use)',
            'image' => 'images/aspirin.jpg',
        ]); */
        Generic::factory()->count(8)->create();
    }
} 