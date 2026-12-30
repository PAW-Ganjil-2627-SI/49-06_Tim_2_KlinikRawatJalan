<?php

namespace Database\Seeders;

use App\Models\Pasien;
use Illuminate\Database\Seeder;

class PasienSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nik' => '3279010101000001', 'nama' => 'Rizky Maulana', 'jenis_kelamin' => 'Laki-laki', 'tanggal_lahir' => '2000-01-15', 'no_hp' => '081298760001'],
            ['nik' => '3279014202990002', 'nama' => 'Dewi Lestari', 'jenis_kelamin' => 'Perempuan', 'tanggal_lahir' => '1999-02-20', 'no_hp' => '081298760002'],
            ['nik' => '3279012003950003', 'nama' => 'Agus Setiawan', 'jenis_kelamin' => 'Laki-laki', 'tanggal_lahir' => '1995-03-20', 'no_hp' => '081298760003'],
        ];

        foreach ($data as $item) {
            Pasien::updateOrCreate(['nik' => $item['nik']], $item);
        }
    }
}
