<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun Admin
    User::create([
        'name' => 'Admin Bagas Prayogi',
        'email' => 'bagasprayogi876@gmail.com',
        'password' => Hash::make('password123'),
        'role' => 'admin',
    ]);

    // Akun Customer (Opsional buat ngetes)
    User::create([
        'name' => 'Pelanggan Setia',
        'email' => 'customer@gmail.com',
        'password' => Hash::make('password123'),
        'role' => 'user',
    ]);
    }
}
