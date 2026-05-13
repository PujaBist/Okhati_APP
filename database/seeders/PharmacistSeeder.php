<?php

namespace Database\Seeders;

use App\Models\Pharmacist;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PharmacistSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      /*  Pharmacists::create([
        'name' => 'Admin Pharmacy',
        'email' => 'admin@pharmacy.com',
        'phone' => '9800000000',
        'password' => bcrypt('123456'),
        'profile_image' => 'images/default.png',
        'pharmacy_name' => 'OKHATI Pharmacy',
        'pharmacy_address' => 'Kathmandu, Nepal',
        'license_number' => 'LIC123456',
        'is_verified' => 1,
    ]); */
    Pharmacist::factory()->count(8)->create();
    }
}