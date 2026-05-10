<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JenisIuran;

class JenisIuranSeeder extends Seeder
{
    public function run(): void
    {
        $jenisIuran = [
            [
                'nama' => 'Iuran Sampah',
                'nominal' => 3000,
                'deskripsi' => 'Iuran mingguan untuk pengelolaan sampah RT',
                'is_active' => true,
                'periode' => 'minggu',
            ],
            [
                'nama' => 'Iuran Sosial (Daska)',
                'nominal' => 5000,
                'deskripsi' => 'Iuran untuk dana sosial (santunan, dll)',
                'periode' => 'minggu',
                'is_active' => true,
            ],
        ];

        foreach ($jenisIuran as $jenis) {
            JenisIuran::firstOrCreate(['nama' => $jenis['nama']], $jenis);
        }
    }
}
