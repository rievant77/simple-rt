<?php

namespace App\Exports;

use App\Models\Bantuan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BantuanExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $tahun;

    public function __construct($tahun = null)
    {
        $this->tahun = $tahun ?? date('Y');
    }

    public function collection()
    {
        return Bantuan::with('warga')
            ->whereYear('tanggal_pemberian', $this->tahun)
            ->orderBy('tanggal_pemberian', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'NIK',
            'Nama Penerima',
            'Jenis Bantuan',
            'Nominal',
            'Sumber Dana',
            'Keterangan',
        ];
    }

    public function map($bantuan): array
    {
        return [
            $bantuan->tanggal_pemberian->format('Y-m-d'),
            $bantuan->warga->nik ?? '-',
            $bantuan->warga->nama ?? '-',
            $bantuan->jenis_bantuan,
            $bantuan->nominal ?? 0,
            $bantuan->sumber_dana,
            $bantuan->keterangan,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
