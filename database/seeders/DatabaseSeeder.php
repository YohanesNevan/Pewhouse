<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin (Tidak bisa dibuat lewat halaman register publik)
        User::updateOrCreate(
            ['email' => 'admin@pewhouse.com'],
            [
                'name' => 'Admin Pewhouse',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        // 2. Akun Adopter Contoh
        User::updateOrCreate(
            ['email' => 'adopter@pewhouse.com'],
            [
                'name' => 'Adopter Pewhouse',
                'password' => Hash::make('password123'),
                'role' => 'adopter',
            ]
        );
    }
}