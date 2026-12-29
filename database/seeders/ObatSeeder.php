<?php

namespace Database\Seeders;

use App\Models\Tabel_Obat;
use Illuminate\Database\Seeder;

class ObatSeeder extends Seeder
{
    public function run(): void
    {
        Tabel_Obat::create(['nama_obat' => 'Paracetamol', 'kategori' => 'Analgesik', 'sediaan' => 'Tablet', 'pabrikan' => 'Kimia Farma']);
        Tabel_Obat::create(['nama_obat' => 'Amoxicillin', 'kategori' => 'Antibiotik', 'sediaan' => 'Kapsul', 'pabrikan' => 'Indofarma']);
        Tabel_Obat::create(['nama_obat' => 'OBH Combi', 'kategori' => 'Obat Batuk', 'sediaan' => 'Sirup', 'pabrikan' => 'Combiphar']);
    }
}
