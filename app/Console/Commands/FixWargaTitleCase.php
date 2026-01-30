<?php

namespace App\Console\Commands;

use App\Models\Warga;
use Illuminate\Console\Command;

class FixWargaTitleCase extends Command
{
    protected $signature = 'warga:fix-title-case';

    protected $description = 'Convert existing warga text fields to title case (capitalize first letter of each word)';

    public function handle(): int
    {
        $this->info('Starting title case conversion for existing warga data...');

        $count = 0;
        $total = Warga::count();

        $this->output->progressStart($total);

        Warga::chunk(100, function ($wargas) use (&$count) {
            foreach ($wargas as $warga) {
                $updated = false;

                // Convert nama_depan
                if ($warga->nama_depan) {
                    $newValue = ucwords(strtolower($warga->nama_depan));
                    if ($newValue !== $warga->nama_depan) {
                        $warga->nama_depan = $newValue;
                        $updated = true;
                    }
                }

                // Convert nama_belakang
                if ($warga->nama_belakang) {
                    $newValue = ucwords(strtolower($warga->nama_belakang));
                    if ($newValue !== $warga->nama_belakang) {
                        $warga->nama_belakang = $newValue;
                        $updated = true;
                    }
                }

                // Convert nama (regenerate from nama_depan + nama_belakang)
                $namaFull = trim(($warga->nama_depan ?? '') . ' ' . ($warga->nama_belakang ?? ''));
                if ($namaFull !== $warga->nama) {
                    $warga->nama = $namaFull;
                    $updated = true;
                }

                // Convert nama_alias
                if ($warga->nama_alias) {
                    $newValue = ucwords(strtolower($warga->nama_alias));
                    if ($newValue !== $warga->nama_alias) {
                        $warga->nama_alias = $newValue;
                        $updated = true;
                    }
                }

                // Convert tempat_lahir
                if ($warga->tempat_lahir) {
                    $newValue = ucwords(strtolower($warga->tempat_lahir));
                    if ($newValue !== $warga->tempat_lahir) {
                        $warga->tempat_lahir = $newValue;
                        $updated = true;
                    }
                }

                // Convert pekerjaan
                if ($warga->pekerjaan) {
                    $newValue = ucwords(strtolower($warga->pekerjaan));
                    if ($newValue !== $warga->pekerjaan) {
                        $warga->pekerjaan = $newValue;
                        $updated = true;
                    }
                }

                // Convert alamat
                if ($warga->alamat) {
                    $newValue = ucwords(strtolower($warga->alamat));
                    if ($newValue !== $warga->alamat) {
                        $warga->alamat = $newValue;
                        $updated = true;
                    }
                }

                if ($updated) {
                    $warga->save();
                    $count++;
                }

                $this->output->progressAdvance();
            }
        });

        $this->output->progressFinish();

        $this->info("Done! Updated {$count} warga records to title case.");

        return Command::SUCCESS;
    }
}
