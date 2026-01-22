<?php

namespace App\Exports\Laporan;

use App\Models\Warga;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanBalitaExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    public function collection()
    {
        return Warga::with('kartuKeluarga')
            ->get()
            ->filter(fn($w) => $w->usia <= 5)
            ->values();
    }

    public function headings(): array
    {
        return [
            'No',
            'NIK',
            'Nama',
            'L/P',
            'Usia',
            'No. KK',
            'Nama Orang Tua',
            'Alamat',
        ];
    }

    public function map($warga): array
    {
        static $no = 0;
        $no++;
        $kepala = $warga->kartuKeluarga?->anggota?->where('is_kepala_keluarga', true)->first();
        return [
            $no,
            $warga->nik,
            $warga->nama_lengkap,
            $warga->jenis_kelamin,
            $warga->usia . ' th',
            $warga->kartuKeluarga->no_kk ?? '-',
            $kepala?->nama_lengkap ?? '-',
            $warga->kartuKeluarga->alamat ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function title(): string
    {
        return 'Data Balita';
    }
}
