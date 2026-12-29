<?php

namespace Database\Seeders;

use App\Models\Pasien;
use Illuminate\Database\Seeder;

class PasienSeeder extends Seeder
{
    public function run(): void
    {
        Pasien::create([
            'nik' => '3201000000000001',
            'nama' => 'Nakiesha',
            'email' => 'nakiesha@example.com',
            'jenis_kelamin' => 'Perempuan',
            'tanggal_lahir' => '2000-03-12',
            'no_hp' => '085893261403',
        ]);

        Pasien::create([
            'nik' => '3201000000000002',
            'nama' => 'Savion',
            'email' => 'savion@example.com',
            'jenis_kelamin' => 'Laki-laki',
            'tanggal_lahir' => '1995-07-20',
            'no_hp' => '081343658392',
        ]);
    }
}