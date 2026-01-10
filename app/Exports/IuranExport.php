<?php

namespace App\Exports;

use App\Models\Iuran;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class IuranExport implements FromQuery, WithHeadings, WithMapping, WithStyles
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
        $query = Iuran::with(['kartuKeluarga.kepalaKeluarga', 'jenisIuran']);

        if ($this->bulan) {
            $query->where('bulan', $this->bulan);
        }
        $query->where('tahun', $this->tahun);

        return $query->orderBy('bulan')->orderBy('kartu_keluarga_id');
    }

    public function headings(): array
    {
        return [
            'No. KK',
            'Kepala Keluarga',
            'Jenis Iuran',
            'Bulan',
            'Tahun',
            'Nominal',
            'Status',
            'Tanggal Bayar',
            'Keterangan',
        ];
    }

    public function map($iuran): array
    {
        return [
            $iuran->kartuKeluarga->no_kk ?? '-',
            $iuran->kartuKeluarga->kepalaKeluarga->nama ?? '-',
            $iuran->jenisIuran->nama ?? '-',
            $iuran->bulan,
            $iuran->tahun,
            $iuran->nominal,
            ucfirst($iuran->status),
            $iuran->tanggal_bayar ? $iuran->tanggal_bayar->format('Y-m-d') : '-',
            $iuran->keterangan,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
