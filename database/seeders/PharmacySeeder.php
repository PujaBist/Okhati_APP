<?php

namespace Database\Seeders;

use App\Models\Pharmacy;
use App\Models\User;
use Illuminate\Database\Seeder;

class PharmacySeeder extends Seeder
{
    public function run(): void
    {
        $pharmacists = User::role('pharmacist')->get();

        $pharmacyData = [
            [
                'pharmacy_name'                  => 'Arogya Medical Hall',
                'owner_name'                     => 'Bikash Shrestha',
                'phone'                          => '014412301',
                'address'                        => 'New Road, Kathmandu',
                'drug_license_number'            => 'DDA-KTM-2024-001',
                'pharmacist_registration_number' => 'NPC-KTM-1001',
                'pan_vat_number'                 => '301456789',
                'pharmacy_type'                  => 'retail',
                'profile_completed'              => true,
                'is_approved'                    => true,
            ],
            [
                'pharmacy_name'                  => 'Swastha Aushadhi Pasal',
                'owner_name'                     => 'Sunita Maharjan',
                'phone'                          => '015523412',
                'address'                        => 'Pulchowk, Lalitpur',
                'drug_license_number'            => 'DDA-LTP-2024-002',
                'pharmacist_registration_number' => 'NPC-LTP-1002',
                'pan_vat_number'                 => '302456789',
                'pharmacy_type'                  => 'retail',
                'profile_completed'              => true,
                'is_approved'                    => true,
            ],
            [
                'pharmacy_name'                  => 'Janaki Drug Store',
                'owner_name'                     => 'Dipendra Thapa',
                'phone'                          => '061523000',
                'address'                        => 'Prithvi Chowk, Pokhara',
                'drug_license_number'            => 'DDA-PKR-2024-003',
                'pharmacist_registration_number' => 'NPC-PKR-1003',
                'pan_vat_number'                 => '303456789',
                'pharmacy_type'                  => 'retail',
                'profile_completed'              => true,
                'is_approved'                    => false,
            ],
        ];

        foreach ($pharmacyData as $index => $data) {
            if (isset($pharmacists[$index])) {
                Pharmacy::firstOrCreate(
                    ['drug_license_number' => $data['drug_license_number']],
                    array_merge($data, [
                        'user_id'        => $pharmacists[$index]->id,
                        'documents_path' => [],
                    ])
                );
            }
        }
    }
}
