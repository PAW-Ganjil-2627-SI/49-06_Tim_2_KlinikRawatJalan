<?php

namespace Database\Seeders;

use App\Models\Ruang;
use Illuminate\Database\Seeder;

class RuangSeeder extends Seeder
{
    public function run(): void
    {
        $umum = Ruang::create(['nama_ruang' => 'Poli Umum 1', 'jenis_poli' => 'Umum', 'gedung' => 'A', 'lantai' => 1, 'kapasitas' => '10']);
        $gigi = Ruang::create(['nama_ruang' => 'Poli Gigi 1', 'jenis_poli' => 'Gigi', 'gedung' => 'B', 'lantai' => 2, 'kapasitas' => '5']);
        $umum->alatMedis()->create(['nama_alat' => 'Stetoskop', 'jumlah' => 3, 'kondisi' => 'Baik', 'tahun_pengadaan' => 2024]);
        $gigi->alatMedis()->create(['nama_alat' => 'Dental Unit', 'jumlah' => 1, 'kondisi' => 'Baik', 'tahun_pengadaan' => 2023]);
    }
}
