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
                'deskripsi' => 'Iuran bulanan untuk pengelolaan sampah RT',
                'is_active' => true,
            ],
            [
                'nama' => 'Iuran Keamanan',
                'nominal' => 10000,
                'deskripsi' => 'Iuran bulanan untuk keamanan lingkungan',
                'is_active' => true,
            ],
            [
                'nama' => 'Iuran Sosial',
                'nominal' => 5000,
                'deskripsi' => 'Iuran untuk dana sosial (santunan, dll)',
                'is_active' => true,
            ],
        ];

        foreach ($jenisIuran as $jenis) {
            JenisIuran::firstOrCreate(['nama' => $jenis['nama']], $jenis);
        }
    }
}
