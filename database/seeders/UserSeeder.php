<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash; // Tambahkan ini

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@toko.com',
            'password' => Hash::make('password123'),
            'role'     => 'admin',
        ]);

      // Akun Kasir
        User::create([
            'name'     => 'Kasir Utama',
            'email'    => 'kasir@toko.com',
            'password' => Hash::make('password123'),
            'role'     => 'kasir', // <--- Pastikan pakai tanda petik satu seperti ini
        ]);
    }
}