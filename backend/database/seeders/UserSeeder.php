<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'),
            'nama_lengkap' => 'Administrator',
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create first petugas user
        User::create([
            'username' => 'petugas1',
            'email' => 'petugas1@example.com',
            'password' => Hash::make('petugas123'),
            'nama_lengkap' => 'Petugas Satu',
            'role' => 'petugas',
            'is_active' => true,
        ]);

        // Create second petugas user
        User::create([
            'username' => 'petugas2',
            'email' => 'petugas2@example.com',
            'password' => Hash::make('petugas456'),
            'nama_lengkap' => 'Petugas Dua',
            'role' => 'petugas',
            'is_active' => true,
        ]);
    }
}