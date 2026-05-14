<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{

    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            UserlinkageSeeder::class,
            PharmacistSeeder::class,
            NotificationSeeder::class,
            MedicineSeeder::class,
            GenericSeeder::class,
            DoseSeeder::class,
            DispatchSeeder::class

        ]);

    }
}