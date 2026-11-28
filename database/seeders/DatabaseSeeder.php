<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('123'),
                'role'     => 'admin',
            ]
        );

        // Akun Petugas
        User::updateOrCreate(
            ['email' => 'petugas@gmail.com'],
            [
                'name'     => 'Petugas',
                'password' => Hash::make('123'),
                'role'     => 'petugas',
            ]
        );
    }
}