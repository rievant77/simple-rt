<?php

namespace App\Exports;

use App\Models\KartuKeluarga;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class KartuKeluargaExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return KartuKeluarga::with('anggota')->orderBy('no_kk')->get();
    }

    public function headings(): array
    {
        return [
            'No. KK',
            'Kepala Keluarga',
            'Alamat',
            'RT',
            'RW',
            'Kelurahan',
            'Kecamatan',
            'Kota',
            'Jumlah Anggota',
        ];
    }

    public function map($kk): array
    {
        $kepala = $kk->anggota->where('is_kepala_keluarga', true)->first();

        return [
            $kk->no_kk,
            $kepala->nama ?? '-',
            $kk->alamat,
            $kk->rt,
            $kk->rw,
            $kk->kelurahan,
            $kk->kecamatan,
            $kk->kota,
            $kk->anggota->count(),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
