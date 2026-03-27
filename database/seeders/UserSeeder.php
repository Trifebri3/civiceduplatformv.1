<?php

namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Superadmin
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@civilianz.test',
            'password' => Hash::make('password'),
            'role' => 1,
            'nomor_induk' => 'SA001',
            'is_active' => true,
        ]);

        // 2. Admin Administrasi
        User::create([
            'name' => 'Admin Adminis',
            'email' => 'adminis@civilianz.test',
            'password' => Hash::make('password'),
            'role' => 2,
            'nomor_induk' => 'AD001',
            'is_active' => true,
        ]);

        // 3. Admin Program
        User::create([
            'name' => 'Admin Program',
            'email' => 'program@civilianz.test',
            'password' => Hash::make('password'),
            'role' => 3,
            'nomor_induk' => 'AP001',
            'is_active' => true,
        ]);

        // 4. User Biasa
        User::create([
            'name' => 'User Sipil',
            'email' => 'user@civilianz.test',
            'password' => Hash::make('password'),
            'role' => 4,
            'nomor_induk' => 'US001',
            'is_active' => true,
        ]);
    }
}