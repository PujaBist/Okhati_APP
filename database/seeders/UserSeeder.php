<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       
       /*  User::create([
    //     'name' => 'puja',
    //     'email' => 'bistpuja71@gmail.com',
    //     'password' => Hash::make('123456'),
    //     'role' => 'admin',
    //     'otp' => null,
    //     'otp_expires_at' => null,
    //     'token' => null, ]); */
        User::factory()->count(8)->create();
   
    }
}