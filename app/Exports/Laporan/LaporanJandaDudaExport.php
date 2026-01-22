<?php

namespace App\Exports\Laporan;

use App\Models\Warga;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanJandaDudaExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    public function collection()
    {
        return Warga::with('kartuKeluarga')
            ->whereIn('status_kawin', ['cerai_hidup', 'cerai_mati'])
            ->orWhere('is_janda_duda', true)
            ->orderBy('nama_depan')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'NIK',
            'Nama',
            'L/P',
            'Usia',
            'Status',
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
            ucwords(str_replace('_', ' ', $warga->status_kawin)),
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
        return 'Data Janda Duda';
    }
}
