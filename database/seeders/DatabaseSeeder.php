<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            JenisIuranSeeder::class,
        ]);

        // Seed default settings
        $this->seedSettings();
    }

    /**
     * Seed default application settings
     */
    private function seedSettings(): void
    {
        // Identity settings
        $identitySettings = [
            'app_name' => 'SI-RT 03',
            'app_tagline' => 'Sistem Informasi RT 03 RW 03 Desa Gasol',
        ];

        foreach ($identitySettings as $key => $value) {
            Setting::set($key, $value, 'string', 'identity');
        }

        // Surat settings (for letters and PDF)
        $suratSettings = [
            'nama_rt' => 'RT 03',
            'nama_rw' => 'RW 03',
            'nama_kelurahan' => 'Desa Gasol',
            'nama_kecamatan' => 'Cugenang',
            'nama_kabupaten' => 'Kabupaten Cianjur',
            'nama_provinsi' => 'Jawa Barat',
            'alamat_rt' => 'Desa Gasol, Kec. Cugenang, Kab. Cianjur',
            'nama_penandatangan' => 'Maulana Ishak Basyar',
            'jabatan_penandatangan' => 'Ketua RT 03',
            'nama_wakil_rt' => 'Deni Wisnu',
            'jabatan_wakil_rt' => 'Wakil Ketua RT 03',
        ];

        foreach ($suratSettings as $key => $value) {
            Setting::set($key, $value, 'string', 'surat');
        }

        // General settings
        $generalSettings = [
            'nominal_denda_ronda' => '10000',
        ];

        foreach ($generalSettings as $key => $value) {
            Setting::set($key, $value, 'string', 'general');
        }
    }
}
