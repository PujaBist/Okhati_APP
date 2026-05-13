<?php

namespace Database\Seeders;

use App\Models\Notification;
use App\Models\Dose;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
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
        Notification::factory()->count(8)->create();
    }
}