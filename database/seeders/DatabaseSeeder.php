<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin (role di-set langsung agar aman dari mass assignment)
        $admin = User::updateOrCreate(
            ['email' => 'admin@pewhouse.com'],
            [
                'name' => 'Admin Pewhouse',
                'password' => Hash::make('password123'),
            ]
        );
        $admin->role = 'admin';
        $admin->email_verified_at = now();
        $admin->save();

        // 2. Akun Adopter Contoh
        $adopter = User::updateOrCreate(
            ['email' => 'adopter@pewhouse.com'],
            [
                'name' => 'Adopter Pewhouse',
                'password' => Hash::make('password123'),
            ]
        );
        $adopter->role = 'adopter';
        $adopter->email_verified_at = now();
        $adopter->save();

        // 3. Seed data master kategori & hewan contoh
        $this->call([
            CategorySeeder::class,
            AnimalSeeder::class,
        ]);
    }
}
