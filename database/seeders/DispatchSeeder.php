<?php

namespace Database\Seeders;

use App\Models\Dispatch;
use App\Models\Dose;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DispatchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /*  Dispatch::create([
        'dose_id' => Dose::first()->id,
        'user_id' => User::first()->id,
        'quantity' => 2,
        'dispatch_datetime' => now(),
    ]); */
    Dispatch::factory()->count(8)->create();
    }
}