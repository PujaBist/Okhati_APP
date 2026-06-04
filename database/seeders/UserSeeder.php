<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure roles exist
        foreach (['admin', 'pharmacist', 'user'] as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        // ── Admin ──────────────────────────────────────────
        $admin = User::firstOrCreate(
            ['email' => 'admin@okhati.com.np'],
            [
                'name'     => 'Ramesh Adhikari',
                'phone'    => '9841000001',
                'password' => Hash::make('password'),
            ]
        );
        $admin->assignRole('admin');

        // ── Pharmacists ────────────────────────────────────
        $pharmacists = [
            ['name' => 'Bikash Shrestha',   'email' => 'bikash@okhati.com.np',   'phone' => '9841100001'],
            ['name' => 'Sunita Maharjan',   'email' => 'sunita@okhati.com.np',   'phone' => '9841100002'],
            ['name' => 'Dipendra Thapa',    'email' => 'dipendra@okhati.com.np', 'phone' => '9841100003'],
        ];

        foreach ($pharmacists as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name'     => $data['name'],
                    'phone'    => $data['phone'],
                    'password' => Hash::make('password'),
                ]
            );
            $user->assignRole('pharmacist');
        }

        // ── Patients / Users ───────────────────────────────
        $patients = [
            ['name' => 'Anil Kumar Yadav',    'email' => 'anil@gmail.com',    'phone' => '9801200001'],
            ['name' => 'Sita Devi Poudel',    'email' => 'sita@gmail.com',    'phone' => '9801200002'],
            ['name' => 'Narayan Prasad Joshi', 'email' => 'narayan@gmail.com', 'phone' => '9801200003'],
            ['name' => 'Kamala Tamang',        'email' => 'kamala@gmail.com',  'phone' => '9801200004'],
            ['name' => 'Bijay Gurung',         'email' => 'bijay@gmail.com',   'phone' => '9801200005'],
            ['name' => 'Saraswati Karki',      'email' => 'saraswati@gmail.com','phone' => '9801200006'],
        ];

        foreach ($patients as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name'     => $data['name'],
                    'phone'    => $data['phone'],
                    'password' => Hash::make('password'),
                ]
            );
            $user->assignRole('user');
        }
    }
}
