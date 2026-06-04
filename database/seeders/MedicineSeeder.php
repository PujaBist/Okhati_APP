<?php

namespace Database\Seeders;

use App\Models\Medicine;
use Illuminate\Database\Seeder;

class MedicineSeeder extends Seeder
{
    public function run(): void
    {
        $medicines = [
            // Paracetamol brands available in Nepal
            [
                'name'         => 'Panadol',
                'generic_name' => 'Paracetamol',
                'classification' => 'Analgesic / Antipyretic',
                'manufacturer' => 'GlaxoSmithKline',
                'price'        => 5.00,
                'stock'        => 500,
                'expiry_date'  => '2027-06-30',
                'batch_no'     => 'PAN-2024-001',
            ],
            [
                'name'         => 'Calpol 500',
                'generic_name' => 'Paracetamol',
                'classification' => 'Analgesic / Antipyretic',
                'manufacturer' => 'GlaxoSmithKline Nepal',
                'price'        => 4.50,
                'stock'        => 400,
                'expiry_date'  => '2027-03-31',
                'batch_no'     => 'CAL-2024-002',
            ],
            // Antibiotics
            [
                'name'         => 'Mox 500',
                'generic_name' => 'Amoxicillin',
                'classification' => 'Antibiotic',
                'manufacturer' => 'Ranbaxy Nepal',
                'price'        => 12.00,
                'stock'        => 300,
                'expiry_date'  => '2026-12-31',
                'batch_no'     => 'MOX-2024-003',
            ],
            [
                'name'         => 'Zithromax 500',
                'generic_name' => 'Azithromycin',
                'classification' => 'Antibiotic',
                'manufacturer' => 'Pfizer Nepal',
                'price'        => 45.00,
                'stock'        => 200,
                'expiry_date'  => '2026-09-30',
                'batch_no'     => 'ZIT-2024-004',
            ],
            // Diabetes
            [
                'name'         => 'Glucophage 500',
                'generic_name' => 'Metformin',
                'classification' => 'Antidiabetic',
                'manufacturer' => 'Merck Nepal',
                'price'        => 8.00,
                'stock'        => 600,
                'expiry_date'  => '2027-01-31',
                'batch_no'     => 'GLU-2024-005',
            ],
            [
                'name'         => 'Formin 850',
                'generic_name' => 'Metformin',
                'classification' => 'Antidiabetic',
                'manufacturer' => 'Lomus Pharmaceuticals Nepal',
                'price'        => 7.00,
                'stock'        => 450,
                'expiry_date'  => '2027-02-28',
                'batch_no'     => 'FOR-2024-006',
            ],
            // Blood pressure
            [
                'name'         => 'Amlopin 5',
                'generic_name' => 'Amlodipine',
                'classification' => 'Antihypertensive',
                'manufacturer' => 'Sun Pharmaceutical Nepal',
                'price'        => 6.00,
                'stock'        => 350,
                'expiry_date'  => '2027-04-30',
                'batch_no'     => 'AML-2024-007',
            ],
            // Acidity
            [
                'name'         => 'Omez 20',
                'generic_name' => 'Omeprazole',
                'classification' => 'Proton Pump Inhibitor',
                'manufacturer' => 'Dr. Reddy\'s Nepal',
                'price'        => 10.00,
                'stock'        => 400,
                'expiry_date'  => '2026-11-30',
                'batch_no'     => 'OMZ-2024-008',
            ],
            // Allergy
            [
                'name'         => 'Okacet 10',
                'generic_name' => 'Cetirizine',
                'classification' => 'Antihistamine',
                'manufacturer' => 'Cipla Nepal',
                'price'        => 5.50,
                'stock'        => 300,
                'expiry_date'  => '2027-05-31',
                'batch_no'     => 'OKA-2024-009',
            ],
            // Pain / Anti-inflammatory
            [
                'name'         => 'Brufen 400',
                'generic_name' => 'Ibuprofen',
                'classification' => 'NSAID',
                'manufacturer' => 'Abbott Nepal',
                'price'        => 8.00,
                'stock'        => 500,
                'expiry_date'  => '2027-07-31',
                'batch_no'     => 'BRU-2024-010',
            ],
            // Cholesterol
            [
                'name'         => 'Storvas 20',
                'generic_name' => 'Atorvastatin',
                'classification' => 'Statin',
                'manufacturer' => 'Cipla Nepal',
                'price'        => 15.00,
                'stock'        => 250,
                'expiry_date'  => '2026-10-31',
                'batch_no'     => 'STV-2024-011',
            ],
            // ORS
            [
                'name'         => 'Electral ORS',
                'generic_name' => 'Oral Rehydration Salt',
                'classification' => 'Rehydration',
                'manufacturer' => 'FDC Nepal',
                'price'        => 15.00,
                'stock'        => 800,
                'expiry_date'  => '2028-01-31',
                'batch_no'     => 'ELC-2024-012',
            ],
        ];

        foreach ($medicines as $data) {
            Medicine::firstOrCreate(['batch_no' => $data['batch_no']], $data);
        }
    }
}
