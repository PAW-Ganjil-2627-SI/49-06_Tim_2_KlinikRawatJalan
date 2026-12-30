<?php

namespace Database\Seeders;

use App\Models\Ruang;
use Illuminate\Database\Seeder;

class RuangSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_ruang' => 'Ruang Melati', 'jenis_poli' => 'Umum', 'gedung' => 'Gedung A', 'lantai' => 1, 'kapasitas' => '10 orang'],
            ['nama_ruang' => 'Ruang Anggrek', 'jenis_poli' => 'Gigi', 'gedung' => 'Gedung A', 'lantai' => 2, 'kapasitas' => '5 orang'],
            ['nama_ruang' => 'Ruang Mawar', 'jenis_poli' => 'Umum', 'gedung' => 'Gedung B', 'lantai' => 1, 'kapasitas' => '8 orang'],
        ];

        foreach ($data as $item) {
            Ruang::updateOrCreate(['nama_ruang' => $item['nama_ruang']], $item);
        }
    }
}
