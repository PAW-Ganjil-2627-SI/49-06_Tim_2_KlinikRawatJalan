<?php

namespace Database\Seeders;

use App\Models\Dokter;
use Illuminate\Database\Seeder;

class DokterSeeder extends Seeder
{
    public function run(): void
    {
        Dokter::create(['nama' => 'dr. Andi Pratama', 'sip' => 'SIP-001', 'spesialisasi' => 'Umum', 'kontak' => '081200000001']);
        Dokter::create(['nama' => 'drg. Sinta Lestari', 'sip' => 'SIP-002', 'spesialisasi' => 'Gigi', 'kontak' => '081200000002']);
        Dokter::create(['nama' => 'dr. Budi Santoso', 'sip' => 'SIP-003', 'spesialisasi' => 'Anak', 'kontak' => '081200000003']);
    }
}
