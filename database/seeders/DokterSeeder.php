<?php

namespace Database\Seeders;

use App\Models\Dokter;
use Illuminate\Database\Seeder;

class DokterSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'dr. Andi Pratama', 'sip' => 'SIP-001/2026', 'spesialisasi' => 'Umum', 'kontak' => '081234560001'],
            ['nama' => 'drg. Siti Rahmawati', 'sip' => 'SIP-002/2026', 'spesialisasi' => 'Gigi', 'kontak' => '081234560002'],
            ['nama' => 'dr. Budi Santoso', 'sip' => 'SIP-003/2026', 'spesialisasi' => 'Penyakit Dalam', 'kontak' => '081234560003'],
        ];

        foreach ($data as $item) {
            Dokter::updateOrCreate(['sip' => $item['sip']], $item);
        }
    }
}
