<?php

namespace Database\Seeders;

use App\Models\AlatMedis;
use App\Models\Ruang;
use Illuminate\Database\Seeder;

class AlatMedisSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['ruang' => 'Ruang Melati', 'nama_alat' => 'Stetoskop', 'jumlah' => 4, 'kondisi' => 'Baik', 'tahun_pengadaan' => 2024],
            ['ruang' => 'Ruang Anggrek', 'nama_alat' => 'Dental Unit', 'jumlah' => 2, 'kondisi' => 'Baik', 'tahun_pengadaan' => 2023],
            ['ruang' => 'Ruang Mawar', 'nama_alat' => 'Tensimeter', 'jumlah' => 3, 'kondisi' => 'Perlu Perawatan', 'tahun_pengadaan' => 2022],
        ];

        foreach ($data as $item) {
            $ruang = Ruang::where('nama_ruang', $item['ruang'])->firstOrFail();
            unset($item['ruang']);

            AlatMedis::updateOrCreate(
                ['ruang_id' => $ruang->id, 'nama_alat' => $item['nama_alat']],
                $item
            );
        }
    }
}
