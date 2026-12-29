<?php

namespace Database\Seeders;

use App\Models\Tabel_Obat;
use Illuminate\Database\Seeder;

class ObatSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_obat' => 'Paracetamol 500 mg', 'kategori' => 'Analgesik', 'sediaan' => 'Tablet', 'pabrikan' => 'Kimia Farma'],
            ['nama_obat' => 'Amoxicillin 500 mg', 'kategori' => 'Antibiotik', 'sediaan' => 'Kapsul', 'pabrikan' => 'Indofarma'],
            ['nama_obat' => 'Antasida Doen', 'kategori' => 'Antasida', 'sediaan' => 'Sirup', 'pabrikan' => 'Kalbe Farma'],
        ];

        foreach ($data as $item) {
            Tabel_Obat::updateOrCreate(['nama_obat' => $item['nama_obat']], $item);
        }
    }
}
