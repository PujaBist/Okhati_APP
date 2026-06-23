<?php

namespace Database\Seeders;

use App\Models\dose_reminder;

use Illuminate\Database\Seeder;

class Dose_remindersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /*  Notification::create([
            'dose_id' => Dose::first()->id,
            'start_time' => now(),
            'notification_time' => now()->addMinutes(30),
            'repetition' => 'daily',
        ]); */
        dose_reminder::factory()->count(8)->create();
    }
}