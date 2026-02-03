<?php

namespace App\Exports;

use App\Models\Iuran;
use App\Models\JenisIuran;
use App\Models\DendaRonda;
use App\Models\Pengeluaran;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class KasExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $bulan;
    protected $tahun;
    protected $sumber;
    protected $saldoAwal;
    protected $runningBalance;

    public function __construct($bulan, $tahun, $sumber = 'semua')
    {
        $this->bulan = $bulan;
        $this->tahun = $tahun;
        $this->sumber = $sumber;
        $this->saldoAwal = $this->calculateSaldoAwal();
        $this->runningBalance = $this->saldoAwal;
    }

    public function collection()
    {
        $pemasukan = collect();

        // Determine if filtering by specific jenis iuran
        $jenisIuranId = null;
        if (str_starts_with($this->sumber, 'iuran_')) {
            $jenisIuranId = (int) str_replace('iuran_', '', $this->sumber);
        }

        // Pemasukan dari Iuran
        if ($this->sumber === 'semua' || str_starts_with($this->sumber, 'iuran_')) {
            $iuranData = $this->getIuranData($jenisIuranId);
            $pemasukan = $pemasukan->concat($iuranData);
        }

        // Pemasukan dari Denda Ronda
        if ($this->sumber === 'semua' || $this->sumber === 'denda_ronda') {
            $dendaData = $this->getDendaRondaData();
            $pemasukan = $pemasukan->concat($dendaData);
        }

        // Pengeluaran
        $pengeluaran = $this->getPengeluaranData();

        // Merge and Sort
        return $pemasukan->concat($pengeluaran)->sortBy('tanggal')->values();
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Sumber',
            'Keterangan',
            'Masuk',
            'Keluar',
            'Saldo',
        ];
    }

    public function map($row): array
    {
        $this->runningBalance += $row['masuk'] - $row['keluar'];

        return [
            $row['tanggal'] ? Carbon::parse($row['tanggal'])->format('d/m/Y') : '-',
            $row['sumber_label'],
            $row['keterangan'],
            $row['masuk'] > 0 ? $row['masuk'] : '-',
            $row['keluar'] > 0 ? $row['keluar'] : '-',
            $this->runningBalance,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Set header style
        $sheet->getStyle('A1:F1')->applyFromArray([
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FFE0E0E0'],
            ],
        ]);

        // Auto-size columns
        foreach (range('A', 'F') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return [];
    }

    public function title(): string
    {
        $namaBulan = Carbon::create()->month($this->bulan)->isoFormat('MMMM');
        return "Kas {$namaBulan} {$this->tahun}";
    }

    /**
     * Calculate saldo awal before the selected month
     */
    private function calculateSaldoAwal(): float
    {
        $pemasukanIuran = Iuran::where('status', 'lunas')
            ->where(function ($q) {
                $q->where('tahun', '<', $this->tahun)
                    ->orWhere(function ($q2) {
                        $q2->where('tahun', $this->tahun)
                            ->where('bulan', '<', $this->bulan);
                    });
            })->sum('nominal');

        $startOfMonth = Carbon::create($this->tahun, $this->bulan, 1)->startOfMonth();
        $pemasukanDenda = DendaRonda::where('status', 'lunas')
            ->where('penggunaan', 'kas')
            ->where('metode_bayar', 'uang')
            ->where('tanggal_bayar', '<', $startOfMonth)
            ->sum('nominal');

        $pengeluaranAwal = Pengeluaran::where(function ($q) {
            $q->whereYear('tanggal', '<', $this->tahun)
                ->orWhere(function ($q2) {
                    $q2->whereYear('tanggal', $this->tahun)
                        ->whereMonth('tanggal', '<', $this->bulan);
                });
        })->sum('nominal');

        return $pemasukanIuran + $pemasukanDenda - $pengeluaranAwal;
    }

    private function getIuranData(?int $jenisIuranId = null)
    {
        $query = Iuran::with('jenisIuran', 'kartuKeluarga.kepalaKeluarga')
            ->where('status', 'lunas')
            ->where('bulan', $this->bulan)
            ->where('tahun', $this->tahun);

        if ($jenisIuranId) {
            $query->where('jenis_iuran_id', $jenisIuranId);
        }

        return $query->get()->map(function ($item) {
            return [
                'tanggal' => $item->tanggal_bayar,
                'keterangan' => 'Iuran ' . ($item->jenisIuran->nama ?? '-') . ' - ' . ($item->kartuKeluarga?->kepalaKeluarga?->nama ?? 'Warga Terhapus'),
                'masuk' => $item->nominal,
                'keluar' => 0,
                'sumber' => 'iuran',
                'sumber_label' => $item->jenisIuran->nama ?? 'Iuran',
            ];
        });
    }

    private function getDendaRondaData()
    {
        return DendaRonda::with('warga', 'kehadiranRonda')
            ->where('status', 'lunas')
            ->where('penggunaan', 'kas')
            ->where('metode_bayar', 'uang')
            ->whereYear('tanggal_bayar', $this->tahun)
            ->whereMonth('tanggal_bayar', $this->bulan)
            ->get()
            ->map(function ($item) {
                $tanggalKehadiran = $item->kehadiranRonda?->tanggal?->format('d/m/Y') ?? '-';
                return [
                    'tanggal' => $item->tanggal_bayar,
                    'keterangan' => 'Denda Ronda - ' . ($item->warga?->nama ?? 'Warga Terhapus') . ' (Kehadiran: ' . $tanggalKehadiran . ')',
                    'masuk' => $item->nominal,
                    'keluar' => 0,
                    'sumber' => 'denda_ronda',
                    'sumber_label' => 'Denda Ronda',
                ];
            });
    }

    private function getPengeluaranData()
    {
        return Pengeluaran::whereYear('tanggal', $this->tahun)
            ->whereMonth('tanggal', $this->bulan)
            ->get()
            ->map(function ($item) {
                return [
                    'tanggal' => $item->tanggal,
                    'keterangan' => $item->judul . ' (' . $item->kategori . ')',
                    'masuk' => 0,
                    'keluar' => $item->nominal,
                    'sumber' => 'pengeluaran',
                    'sumber_label' => 'Pengeluaran',
                ];
            });
    }
}
