<?php

namespace App\Console\Commands;

use App\Models\Warga;
use Illuminate\Console\Command;

class FixKepalaKeluarga extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'warga:fix-kepala-keluarga';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update is_kepala_keluarga berdasarkan hubungan_keluarga';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Memulai update is_kepala_keluarga...');

        // Update warga dengan hubungan_keluarga = kepala menjadi is_kepala_keluarga = true
        $updatedToTrue = Warga::where('hubungan_keluarga', 'kepala')
            ->where('is_kepala_keluarga', false)
            ->update(['is_kepala_keluarga' => true]);

        $this->info("✓ {$updatedToTrue} warga diupdate: is_kepala_keluarga = true (hubungan_keluarga = kepala)");

        // Update warga dengan hubungan_keluarga != kepala menjadi is_kepala_keluarga = false
        $updatedToFalse = Warga::where('hubungan_keluarga', '!=', 'kepala')
            ->where('is_kepala_keluarga', true)
            ->update(['is_kepala_keluarga' => false]);

        $this->info("✓ {$updatedToFalse} warga diupdate: is_kepala_keluarga = false (hubungan_keluarga != kepala)");

        // Tampilkan statistik
        $totalKepala = Warga::where('is_kepala_keluarga', true)->count();
        $this->newLine();
        $this->info("Total kepala keluarga sekarang: {$totalKepala}");

        return Command::SUCCESS;
    }
}
