<?php

namespace App\Services;

use App\Models\Iuran;
use App\Models\Pengeluaran;
use App\Models\KartuKeluarga;
use App\Models\DendaRonda;
use Carbon\Carbon;

class LaporanService
{
    /**
     * Get financial summary for a specific period.
     */
    public function getFinancialSummary(int $bulan, int $tahun): array
    {
        $totalPemasukanIuran = Iuran::whereMonth('tanggal_bayar', $bulan)
            ->whereYear('tanggal_bayar', $tahun)
            ->where('status', 'lunas')
            ->sum('nominal');

        $totalPemasukanDenda = DendaRonda::whereMonth('tanggal_bayar', $bulan)
            ->whereYear('tanggal_bayar', $tahun)
            ->where('status', 'lunas')
            ->where('penggunaan', 'kas')
            ->where('metode_bayar', 'uang')
            ->sum('nominal');

        $totalPemasukan = $totalPemasukanIuran + $totalPemasukanDenda;

        $totalPengeluaran = Pengeluaran::whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->sum('nominal');

        $saldo = $totalPemasukan - $totalPengeluaran;

        return [
            'bulan' => $bulan,
            'tahun' => $tahun,
            'bulan_label' => Carbon::create()->month($bulan)->translatedFormat('F'),
            'total_pemasukan' => $totalPemasukan,
            'total_pengeluaran' => $totalPengeluaran,
            'saldo' => $saldo,
        ];
    }

    /**
     * Get yearly financial trend data for charts.
     */
    public function getYearlyTrend(int $tahun): array
    {
        $data = [];

        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $pemasukanIuran = Iuran::whereMonth('tanggal_bayar', $bulan)
                ->whereYear('tanggal_bayar', $tahun)
                ->where('status', 'lunas')
                ->sum('nominal');

            $pemasukanDenda = DendaRonda::whereMonth('tanggal_bayar', $bulan)
                ->whereYear('tanggal_bayar', $tahun)
                ->where('status', 'lunas')
                ->where('penggunaan', 'kas')
                ->where('metode_bayar', 'uang')
                ->sum('nominal');

            $pemasukan = $pemasukanIuran + $pemasukanDenda;

            $pengeluaran = Pengeluaran::whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun)
                ->sum('nominal');

            $data[] = [
                'bulan' => Carbon::create()->month($bulan)->translatedFormat('M'),
                'pemasukan' => (float) $pemasukan,
                'pengeluaran' => (float) $pengeluaran,
                'saldo' => (float) ($pemasukan - $pengeluaran),
            ];
        }

        return $data;
    }

    /**
     * Get tunggakan (unpaid dues) report.
     */
    public function getTunggakanReport(int $bulan, int $tahun): array
    {
        $tunggakan = KartuKeluarga::with(['kepalaKeluarga', 'iuran' => function ($query) use ($bulan, $tahun) {
            $query->where('bulan', $bulan)
                ->where('tahun', $tahun)
                ->where('status', 'belum_bayar')
                ->with('jenisIuran');
        }])
            ->whereHas('iuran', function ($query) use ($bulan, $tahun) {
                $query->where('bulan', $bulan)
                    ->where('tahun', $tahun)
                    ->where('status', 'belum_bayar');
            })
            ->get()
            ->map(function ($kk) {
                return [
                    'kk_id' => $kk->id,
                    'no_kk' => $kk->no_kk,
                    'kepala_keluarga' => $kk->kepalaKeluarga?->nama ?? 'N/A',
                    'alamat' => $kk->alamat,
                    'iuran' => $kk->iuran->map(function ($iuran) {
                        return [
                            'jenis' => $iuran->jenisIuran?->nama ?? 'N/A',
                            'nominal' => $iuran->nominal,
                        ];
                    }),
                    'total_tunggakan' => $kk->iuran->sum('nominal'),
                ];
            });

        return [
            'bulan' => $bulan,
            'tahun' => $tahun,
            'bulan_label' => Carbon::create()->month($bulan)->translatedFormat('F'),
            'total_kk_tunggakan' => $tunggakan->count(),
            'total_nominal' => $tunggakan->sum('total_tunggakan'),
            'detail' => $tunggakan->toArray(),
        ];
    }

    /**
     * Get income by type for pie chart.
     */
    public function getIncomeByType(int $tahun): array
    {
        $incomeData = Iuran::selectRaw('jenis_iuran.nama, SUM(iuran.nominal) as total')
            ->join('jenis_iuran', 'iuran.jenis_iuran_id', '=', 'jenis_iuran.id')
            ->whereYear('iuran.tanggal_bayar', $tahun)
            ->where('iuran.status', 'lunas')
            ->groupBy('jenis_iuran.nama')
            ->get()
            ->map(fn($item) => [
                'label' => $item->nama,
                'value' => (float) $item->total,
            ])
            ->toArray();

        $dendaTotal = DendaRonda::whereYear('tanggal_bayar', $tahun)
            ->where('status', 'lunas')
            ->where('penggunaan', 'kas')
            ->where('metode_bayar', 'uang')
            ->sum('nominal');

        if ($dendaTotal > 0) {
            $incomeData[] = [
                'label' => 'Denda Ronda',
                'value' => (float) $dendaTotal,
            ];
        }

        return $incomeData;
    }

    /**
     * Get expense by category for pie chart.
     */
    public function getExpenseByCategory(int $tahun): array
    {
        return Pengeluaran::selectRaw('kategori, SUM(nominal) as total')
            ->whereYear('tanggal', $tahun)
            ->groupBy('kategori')
            ->get()
            ->map(fn($item) => [
                'label' => $item->kategori ?? 'Lainnya',
                'value' => (float) $item->total,
            ])
            ->toArray();
    }

    /**
     * Generate PDF data for monthly report.
     */
    public function generateMonthlyReportData(int $bulan, int $tahun): array
    {
        $summary = $this->getFinancialSummary($bulan, $tahun);
        $tunggakan = $this->getTunggakanReport($bulan, $tahun);

        $pemasukanDetail = Iuran::with(['kartuKeluarga.kepalaKeluarga', 'jenisIuran'])
            ->whereMonth('tanggal_bayar', $bulan)
            ->whereYear('tanggal_bayar', $tahun)
            ->where('status', 'lunas')
            ->orderBy('tanggal_bayar')
            ->get();

        $pengeluaranDetail = Pengeluaran::with('user')
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal')
            ->get();

        return [
            'summary' => $summary,
            'tunggakan' => $tunggakan,
            'pemasukan_detail' => $pemasukanDetail,
            'pengeluaran_detail' => $pengeluaranDetail,
            'generated_at' => now()->format('d M Y H:i'),
        ];
    }
}
