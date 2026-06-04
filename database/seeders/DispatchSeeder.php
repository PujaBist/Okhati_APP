<?php

namespace Database\Seeders;

use App\Models\Dispatch;
use App\Models\Dose;
use App\Models\User;
use Illuminate\Database\Seeder;

class DispatchSeeder extends Seeder
{
    public function run(): void
    {
        $doses = Dose::with('user')->get();

        if ($doses->isEmpty()) {
            return;
        }

        foreach ($doses as $dose) {
            // Create 1-2 dispatch records per dose
            Dispatch::firstOrCreate(
                [
                    'dose_id'           => $dose->id,
                    'dispatch_datetime' => now()->subDays(7)->format('Y-m-d H:i:s'),
                ],
                [
                    'user_id'           => $dose->user_id,
                    'quantity'          => 14,
                    'dispatch_datetime' => now()->subDays(7),
                ]
            );

            // Second dispatch for some doses
            if ($dose->stock <= 10) {
                Dispatch::firstOrCreate(
                    [
                        'dose_id'           => $dose->id,
                        'dispatch_datetime' => now()->subDays(2)->format('Y-m-d H:i:s'),
                    ],
                    [
                        'user_id'           => $dose->user_id,
                        'quantity'          => 7,
                        'dispatch_datetime' => now()->subDays(2),
                    ]
                );
            }
        }
    }
}
