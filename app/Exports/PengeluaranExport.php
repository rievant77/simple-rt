<?php

namespace App\Exports;

use App\Models\Pengeluaran;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PengeluaranExport implements FromQuery, WithHeadings, WithMapping, WithStyles
{
    protected $bulan;
    protected $tahun;

    public function __construct($bulan = null, $tahun = null)
    {
        $this->bulan = $bulan;
        $this->tahun = $tahun ?? date('Y');
    }

    public function query()
    {
        $query = Pengeluaran::query();

        if ($this->bulan) {
            $query->whereMonth('tanggal', $this->bulan);
        }
        $query->whereYear('tanggal', $this->tahun);

        return $query->orderBy('tanggal', 'desc');
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Judul',
            'Kategori',
            'Nominal',
            'Keterangan',
        ];
    }

    public function map($pengeluaran): array
    {
        return [
            $pengeluaran->tanggal->format('Y-m-d'),
            $pengeluaran->judul,
            $pengeluaran->kategori,
            $pengeluaran->nominal,
            $pengeluaran->keterangan,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
