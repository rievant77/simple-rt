<?php

namespace App\Imports;

use App\Models\KartuKeluarga;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class KartuKeluargaImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        return new KartuKeluarga([
            'no_kk' => $row['no_kk'],
            'alamat' => $row['alamat'] ?? '-',
            'rt' => $row['rt'] ?? '05',
            'rw' => $row['rw'] ?? '02',
            'kelurahan' => $row['kelurahan'] ?? null,
            'kecamatan' => $row['kecamatan'] ?? null,
            'kota' => $row['kota'] ?? null,
        ]);
    }

    public function rules(): array
    {
        return [
            'no_kk' => 'required|string|size:16|unique:kartu_keluarga,no_kk',
        ];
    }
}
