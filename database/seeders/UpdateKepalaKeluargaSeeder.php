<?php

namespace Database\Seeders;

use App\Models\Warga;
use Illuminate\Database\Seeder;

class UpdateKepalaKeluargaSeeder extends Seeder
{
    /**
     * Run the database seeds to fix is_kepala_keluarga based on hubungan_keluarga.
     */
    public function run(): void
    {
        $count = Warga::where('hubungan_keluarga', 'kepala')
            ->where('is_kepala_keluarga', false)
            ->update(['is_kepala_keluarga' => true]);

        $this->command->info("Updated {$count} warga records where hubungan_keluarga = kepala");
    }
}
