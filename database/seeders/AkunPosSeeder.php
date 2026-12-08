<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AkunPosSeeder extends Seeder
{
    public function run(): void
    {
        // 1 Akun Admin Tambahan (Owner)
        User::updateOrCreate(
            ['email' => 'owner@pos.com'],
            [
                'name'     => 'Owner',
                'role'     => 'admin',
                'password' => Hash::make('password123'),
            ]
        );

        // 5 Akun Kasir (Kasir 1 - Kasir 5)
        for ($i = 1; $i <= 5; $i++) {
            User::updateOrCreate(
                ['email' => "kasir{$i}@pos.com"],
                [
                    'name'     => "Kasir {$i}",
                    'role'     => 'kasir',
                    'password' => Hash::make('password123'),
                ]
            );
        }
    }
}