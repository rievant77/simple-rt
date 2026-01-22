<?php

namespace App\Exports\Laporan;

use App\Models\Warga;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanDemografiExport implements FromArray, WithHeadings, WithStyles, WithTitle
{
    public function array(): array
    {
        $warga = Warga::all();
        $total = $warga->count();

        $balita = $warga->filter(fn($w) => $w->usia <= 5)->count();
        $anak = $warga->filter(fn($w) => $w->usia > 5 && $w->usia <= 11)->count();
        $remaja = $warga->filter(fn($w) => $w->usia >= 12 && $w->usia <= 17)->count();
        $dewasa = $warga->filter(fn($w) => $w->usia > 17 && $w->usia < 60)->count();
        $lansia = $warga->filter(fn($w) => $w->usia >= 60)->count();

        return [
            ['Balita (0-5 tahun)', $balita, $total > 0 ? round(($balita / $total) * 100, 1) . '%' : '0%'],
            ['Anak-anak (6-11 tahun)', $anak, $total > 0 ? round(($anak / $total) * 100, 1) . '%' : '0%'],
            ['Remaja (12-17 tahun)', $remaja, $total > 0 ? round(($remaja / $total) * 100, 1) . '%' : '0%'],
            ['Dewasa (18-59 tahun)', $dewasa, $total > 0 ? round(($dewasa / $total) * 100, 1) . '%' : '0%'],
            ['Lansia (60+ tahun)', $lansia, $total > 0 ? round(($lansia / $total) * 100, 1) . '%' : '0%'],
            ['', '', ''],
            ['TOTAL', $total, '100%'],
        ];
    }

    public function headings(): array
    {
        return [
            'Kategori Usia',
            'Jumlah',
            'Persentase',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            7 => ['font' => ['bold' => true]],
        ];
    }

    public function title(): string
    {
        return 'Demografi Usia';
    }
}
