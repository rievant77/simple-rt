<?php

namespace App\Exports\Laporan;

use App\Models\Warga;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanPernikahanExport implements FromArray, WithHeadings, WithStyles, WithTitle
{
    public function array(): array
    {
        $total = Warga::count();
        $belumKawin = Warga::where('status_kawin', 'belum_kawin')->count();
        $kawin = Warga::where('status_kawin', 'kawin')->count();
        $ceraiHidup = Warga::where('status_kawin', 'cerai_hidup')->count();
        $ceraiMati = Warga::where('status_kawin', 'cerai_mati')->count();

        return [
            ['Belum Kawin', $belumKawin, $total > 0 ? round(($belumKawin / $total) * 100, 1) . '%' : '0%'],
            ['Kawin', $kawin, $total > 0 ? round(($kawin / $total) * 100, 1) . '%' : '0%'],
            ['Cerai Hidup', $ceraiHidup, $total > 0 ? round(($ceraiHidup / $total) * 100, 1) . '%' : '0%'],
            ['Cerai Mati', $ceraiMati, $total > 0 ? round(($ceraiMati / $total) * 100, 1) . '%' : '0%'],
            ['', '', ''],
            ['TOTAL', $total, '100%'],
        ];
    }

    public function headings(): array
    {
        return [
            'Status Pernikahan',
            'Jumlah',
            'Persentase',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            6 => ['font' => ['bold' => true]],
        ];
    }

    public function title(): string
    {
        return 'Status Pernikahan';
    }
}
