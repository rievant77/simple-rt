<?php

namespace App\Exports\Laporan;

use App\Models\Warga;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanGenderExport implements FromArray, WithHeadings, WithStyles, WithTitle
{
    public function array(): array
    {
        $total = Warga::count();
        $lakilaki = Warga::where('jenis_kelamin', 'L')->count();
        $perempuan = Warga::where('jenis_kelamin', 'P')->count();

        return [
            ['Laki-laki', $lakilaki, $total > 0 ? round(($lakilaki / $total) * 100, 1) . '%' : '0%'],
            ['Perempuan', $perempuan, $total > 0 ? round(($perempuan / $total) * 100, 1) . '%' : '0%'],
            ['', '', ''],
            ['TOTAL', $total, '100%'],
        ];
    }

    public function headings(): array
    {
        return [
            'Jenis Kelamin',
            'Jumlah',
            'Persentase',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            4 => ['font' => ['bold' => true]],
        ];
    }

    public function title(): string
    {
        return 'Data Gender';
    }
}
