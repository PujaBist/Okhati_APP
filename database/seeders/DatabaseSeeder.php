<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            PharmacySeeder::class,
            GenericSeeder::class,
            MedicineSeeder::class,
            DoseSeeder::class,
         
            PharmacyUserLinkSeeder::class,
            Dose_remindersSeeder::class,
        ]);
    }
}