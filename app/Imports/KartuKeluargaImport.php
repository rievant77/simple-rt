<?php

namespace App\Imports;

use App\Models\KartuKeluarga;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Illuminate\Support\Facades\Log;

class KartuKeluargaImport implements ToModel, WithHeadingRow, SkipsOnError
{
    use SkipsErrors;

    /**
     * Get value from row with multiple possible key names
     */
    protected function getValue(array $row, array $possibleKeys, $default = null)
    {
        foreach ($possibleKeys as $key) {
            if (isset($row[$key]) && $row[$key] !== null && $row[$key] !== '') {
                return $row[$key];
            }
        }
        return $default;
    }

    public function model(array $row)
    {
        // Log the row keys for debugging (can be removed later)
        Log::info('KK Import Row Keys: ' . implode(', ', array_keys($row)));
        Log::info('KK Import Row Values: ' . json_encode($row));

        // Get no_kk with multiple possible column names
        $noKk = $this->getValue($row, [
            'no_kk',
            'no_kk_16_digit',
            'nokk',
            'nomor_kk',
            0  // First column if numeric keys
        ]);

        // Skip if no_kk is empty
        if (empty($noKk)) {
            Log::warning('KK Import: no_kk is empty, skipping row');
            return null;
        }

        // Skip if no_kk already exists
        if (KartuKeluarga::where('no_kk', $noKk)->exists()) {
            Log::info("KK Import: no_kk {$noKk} already exists, skipping");
            return null;
        }

        $alamat = $this->getValue($row, ['alamat', 1], '-');
        $rt = $this->getValue($row, ['rt', 2], '05');
        $rw = $this->getValue($row, ['rw', 3], '02');
        $kelurahan = $this->getValue($row, ['kelurahan', 4]);
        $kecamatan = $this->getValue($row, ['kecamatan', 5]);
        $kota = $this->getValue($row, ['kota', 'kotakabupaten', 'kota_kabupaten', 6]);

        Log::info("KK Import: Creating KK with no_kk: {$noKk}");

        return new KartuKeluarga([
            'no_kk' => $noKk,
            'alamat' => $alamat,
            'rt' => $rt,
            'rw' => $rw,
            'kelurahan' => $kelurahan,
            'kecamatan' => $kecamatan,
            'kota' => $kota,
        ]);
    }
}
