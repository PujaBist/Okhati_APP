<?php

namespace Database\Seeders;

use App\Models\UserLinakge;
use App\Models\User;
use App\Models\UserLinkage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserlinkageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
      /*   UserLinkage::create([
            'master_id' => User::first()->id,
            'slave_id' => User::latest()->first()->id,
            'relation_type' => 'doctor-patient',
            'is_active' => true,
        ]);
     */
    UserLinkage::factory()->count(8)->create();
    }
}