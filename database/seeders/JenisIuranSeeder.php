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
                'nominal' => 50000,
                'deskripsi' => 'Iuran bulanan untuk pengelolaan sampah RT',
                'is_active' => true,
            ],
            [
                'nama' => 'Iuran Keamanan',
                'nominal' => 50000,
                'deskripsi' => 'Iuran bulanan untuk keamanan lingkungan',
                'is_active' => true,
            ],
            [
                'nama' => 'Iuran Sosial',
                'nominal' => 25000,
                'deskripsi' => 'Iuran untuk dana sosial (santunan, dll)',
                'is_active' => true,
            ],
            [
                'nama' => 'Iuran PJU',
                'nominal' => 10000,
                'deskripsi' => 'Iuran Penerangan Jalan Umum',
                'is_active' => true,
            ],
        ];

        foreach ($jenisIuran as $jenis) {
            JenisIuran::create($jenis);
        }
    }
}
