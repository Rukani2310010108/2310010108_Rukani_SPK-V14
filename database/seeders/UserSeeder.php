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
        // 1. Membuat Akun Admin
        User::create([
            'name' => 'Administrator Utama',
            'email' => 'admin@inventory.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // 2. Membuat Akun Apoteker
        User::create([
            'name' => 'Apoteker Farmasi, S.Farm',
            'email' => 'apoteker@inventory.com',
            'password' => Hash::make('password123'),
            'role' => 'apoteker',
        ]);
    }
}
