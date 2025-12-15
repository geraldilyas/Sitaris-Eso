<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin ESO',
            'npm' => '0000000000',
            'email' => 'admin@eso.com',
            'phone' => '081234567890',
            'institution' => 'UKM ESO',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'User Contoh',
            'npm' => '1234567890',
            'email' => 'user@example.com',
            'phone' => '081234567891',
            'institution' => 'Universitas Example',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        User::create([
            'name' => 'John Doe',
            'npm' => '1122334455',
            'email' => 'john@example.com',
            'phone' => '081234567892',
            'institution' => 'Institut Teknologi Example',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        echo "User seeder berhasil dijalankan!\n";
    }
}