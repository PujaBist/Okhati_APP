<?php

namespace Database\Seeders;
use App\Models\Medicine;
 
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MedicineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       /* Medicine::create([
        'name'=>'Paracetamol',
        'generic_name'=>null,
        'classification'=>null,
        'manufacturer'=>null,
        'price'=>2.00,
        'stock'=>10,
        'expiry_date'=>null,
        'batch_no'=>null
       ]); */
       Medicine::factory()->count(8)->create();
   
    }
}