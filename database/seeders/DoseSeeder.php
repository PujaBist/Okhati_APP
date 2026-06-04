<?php

namespace Database\Seeders;

use App\Models\Dose;
use App\Models\Medicine;
use App\Models\User;
use Illuminate\Database\Seeder;

class DoseSeeder extends Seeder
{
    public function run(): void
    {
        $patients = User::role('user')->get();
        $medicines = Medicine::all();

        if ($patients->isEmpty() || $medicines->isEmpty()) {
            return;
        }

        $doses = [
            // Patient 1 — Anil Kumar Yadav (diabetic + BP)
            [
                'user_id'        => $patients->get(0)?->id,
                'medicine_id'    => $medicines->where('generic_name', 'Metformin')->first()?->id,
                'frequency'      => 'daily',
                'stock'          => 28,
                'reminder'       => true,
                'start_datetime' => now()->subDays(30),
                'strict_mode'    => true,
            ],
            [
                'user_id'        => $patients->get(0)?->id,
                'medicine_id'    => $medicines->where('generic_name', 'Amlodipine')->first()?->id,
                'frequency'      => 'daily',
                'stock'          => 14,
                'reminder'       => true,
                'start_datetime' => now()->subDays(30),
                'strict_mode'    => false,
            ],
            // Patient 2 — Sita Devi Poudel (allergy + acidity)
            [
                'user_id'        => $patients->get(1)?->id,
                'medicine_id'    => $medicines->where('generic_name', 'Cetirizine')->first()?->id,
                'frequency'      => 'daily',
                'stock'          => 10,
                'reminder'       => true,
                'start_datetime' => now()->subDays(7),
                'strict_mode'    => false,
            ],
            [
                'user_id'        => $patients->get(1)?->id,
                'medicine_id'    => $medicines->where('generic_name', 'Omeprazole')->first()?->id,
                'frequency'      => 'daily',
                'stock'          => 20,
                'reminder'       => false,
                'start_datetime' => now()->subDays(14),
                'strict_mode'    => false,
            ],
            // Patient 3 — Narayan Prasad Joshi (cholesterol)
            [
                'user_id'        => $patients->get(2)?->id,
                'medicine_id'    => $medicines->where('generic_name', 'Atorvastatin')->first()?->id,
                'frequency'      => 'daily',
                'stock'          => 7,
                'reminder'       => true,
                'start_datetime' => now()->subDays(60),
                'strict_mode'    => false,
            ],
            // Patient 4 — Kamala Tamang (fever + antibiotic)
            [
                'user_id'        => $patients->get(3)?->id,
                'medicine_id'    => $medicines->where('name', 'Panadol')->first()?->id,
                'frequency'      => 'daily',
                'stock'          => 6,
                'reminder'       => true,
                'start_datetime' => now()->subDays(3),
                'strict_mode'    => false,
            ],
            [
                'user_id'        => $patients->get(3)?->id,
                'medicine_id'    => $medicines->where('generic_name', 'Azithromycin')->first()?->id,
                'frequency'      => 'daily',
                'stock'          => 3,
                'reminder'       => true,
                'start_datetime' => now()->subDays(2),
                'strict_mode'    => true,
            ],
            // Patient 5 — Bijay Gurung (pain relief)
            [
                'user_id'        => $patients->get(4)?->id,
                'medicine_id'    => $medicines->where('generic_name', 'Ibuprofen')->first()?->id,
                'frequency'      => 'daily',
                'stock'          => 12,
                'reminder'       => false,
                'start_datetime' => now()->subDays(5),
                'strict_mode'    => false,
            ],
        ];

        foreach ($doses as $data) {
            if ($data['user_id'] && $data['medicine_id']) {
                Dose::firstOrCreate(
                    ['user_id' => $data['user_id'], 'medicine_id' => $data['medicine_id']],
                    $data
                );
            }
        }
    }
}
