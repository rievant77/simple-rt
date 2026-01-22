<?php

namespace App\Exports\Laporan;

use App\Models\Warga;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanLansiaExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    public function collection()
    {
        return Warga::with('kartuKeluarga')
            ->get()
            ->filter(fn($w) => $w->usia >= 60)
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
            'Alamat',
            'No. HP',
        ];
    }

    public function map($warga): array
    {
        static $no = 0;
        $no++;
        return [
            $no,
            $warga->nik,
            $warga->nama_lengkap,
            $warga->jenis_kelamin,
            $warga->usia . ' th',
            $warga->kartuKeluarga->no_kk ?? '-',
            $warga->kartuKeluarga->alamat ?? '-',
            $warga->no_hp ?? '-',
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
        return 'Data Lansia';
    }
}
