<?php

namespace Database\Seeders;

use App\Models\Pharmacy;
use App\Models\PharmacyUserLink;
use App\Models\User;
use Illuminate\Database\Seeder;

class PharmacyUserLinkSeeder extends Seeder
{
    public function run(): void
    {
        // Get the first approved pharmacy
        $pharmacy = Pharmacy::where('is_approved', true)->first();

        if (! $pharmacy) {
            $this->command->warn('No approved pharmacy found. Run PharmacySeeder first.');
            return;
        }

        // Get all patients (role: user)
        $patients = User::role('user')->get();

        if ($patients->isEmpty()) {
            $this->command->warn('No patients found. Run UserSeeder first.');
            return;
        }

        foreach ($patients as $patient) {
            PharmacyUserLink::firstOrCreate(
                [
                    'user_id'    => $patient->id,
                    'pharmacy_id' => $pharmacy->id,
                ],
                [
                    'linked_at' => now()->subDays(rand(1, 30)),
                ]
            );
        }

        $this->command->info("Linked {$patients->count()} patients to pharmacy: {$pharmacy->pharmacy_name}");
    }
}
