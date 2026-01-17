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
    protected $jenisIuranId;

    public function __construct($bulan = null, $tahun = null, $jenisIuranId = null)
    {
        $this->bulan = $bulan;
        $this->tahun = $tahun ?? date('Y');
        $this->jenisIuranId = $jenisIuranId;
    }

    public function query()
    {
        $query = Iuran::with(['kartuKeluarga.kepalaKeluarga', 'jenisIuran']);

        if ($this->bulan) {
            $query->where('bulan', $this->bulan);
        }
        $query->where('tahun', $this->tahun);

        if ($this->jenisIuranId) {
            $query->where('jenis_iuran_id', $this->jenisIuranId);
        }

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
        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        return [
            $iuran->kartuKeluarga->no_kk ?? '-',
            $iuran->kartuKeluarga->kepalaKeluarga->nama ?? '-',
            $iuran->jenisIuran->nama ?? '-',
            $namaBulan[$iuran->bulan] ?? $iuran->bulan,
            $iuran->tahun,
            $iuran->nominal,
            $iuran->status === 'lunas' ? 'Lunas' : 'Belum Bayar',
            $iuran->tanggal_bayar ? $iuran->tanggal_bayar->format('d/m/Y') : '-',
            $iuran->catatan ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
