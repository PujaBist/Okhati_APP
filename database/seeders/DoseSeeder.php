<?php

namespace Database\Seeders;
use App\Models\Dose;
use App\Models\Medicine;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DoseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          /*  Dose::create([
            'user_id' => User::first()->id,
            'medicine_id' => Medicine::first()->id,
            'frequency' => 'daily',
            'stock' => 10,
            'reminder' => true,
            'start_datetime' => now(),
            'strict_mode' => false,
        ]); */
        Dose::factory()->count(8)->create();
    }
}