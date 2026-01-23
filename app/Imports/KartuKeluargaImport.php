<?php

namespace App\Imports;

use App\Models\KartuKeluarga;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class KartuKeluargaImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
     * Normalize heading keys from Excel to expected format
     */
    protected function normalizeRow(array $row): array
    {
        // Map complex column names to simple field names
        $mapping = [
            'no_kk_16_digit' => 'no_kk',
            'kotakabupaten' => 'kota',
            'kota_kabupaten' => 'kota',
        ];

        $normalized = [];
        foreach ($row as $key => $value) {
            $normalizedKey = $mapping[$key] ?? $key;
            $normalized[$normalizedKey] = $value;
        }

        return $normalized;
    }

    public function model(array $row)
    {
        $row = $this->normalizeRow($row);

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

    public function prepareForValidation(array $row): array
    {
        return $this->normalizeRow($row);
    }

    public function rules(): array
    {
        return [
            'no_kk' => 'required|string|size:16|unique:kartu_keluarga,no_kk',
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'no_kk.required' => 'Kolom No KK wajib diisi.',
            'no_kk.size' => 'No KK harus 16 digit.',
            'no_kk.unique' => 'No KK sudah terdaftar.',
        ];
    }
}
