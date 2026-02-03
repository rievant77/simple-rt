<?php

namespace App\Http\Controllers;

use App\Models\Iuran;
use App\Models\JenisIuran;
use App\Models\DendaRonda;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class KasController extends Controller
{
    public function index(Request $request)
    {
        $bulan = (int) $request->get('bulan', Carbon::now()->month);
        $tahun = (int) $request->get('tahun', Carbon::now()->year);
        $sumber = $request->get('sumber', 'semua'); // Filter: semua, iuran_X (X=id), denda_ronda

        // Get all jenis iuran for filter dropdown
        $jenisIuranList = JenisIuran::where('is_active', true)->orderBy('nama')->get();

        // Calculate Saldo Awal (before start of selected month)
        $saldoAwal = $this->calculateSaldoAwal($bulan, $tahun);

        // Get transactions for the selected month
        $pemasukan = collect();
        $totalPerJenisIuran = [];
        $totalMasukDenda = 0;

        // Determine if filtering by specific jenis iuran
        $jenisIuranId = null;
        if (str_starts_with($sumber, 'iuran_')) {
            $jenisIuranId = (int) str_replace('iuran_', '', $sumber);
        }

        // Pemasukan dari Iuran
        if ($sumber === 'semua' || str_starts_with($sumber, 'iuran_')) {
            $iuranData = $this->getIuranData($bulan, $tahun, $jenisIuranId);
            $pemasukan = $pemasukan->concat($iuranData);

            // Calculate totals per jenis iuran
            foreach ($jenisIuranList as $jenis) {
                $totalPerJenisIuran[$jenis->id] = $iuranData
                    ->where('jenis_iuran_id', $jenis->id)
                    ->sum('masuk');
            }
        }

        // Pemasukan dari Denda Ronda (yang masuk kas)
        if ($sumber === 'semua' || $sumber === 'denda_ronda') {
            $dendaData = $this->getDendaRondaData($bulan, $tahun);
            $pemasukan = $pemasukan->concat($dendaData);
            $totalMasukDenda = $dendaData->sum('masuk');
        }

        // Pengeluaran (filtered by sumber_dana)
        $pengeluaran = $this->getPengeluaranData($bulan, $tahun, $sumber);

        // Merge and Sort
        $transaksi = $pemasukan->concat($pengeluaran)->sortBy('tanggal');

        // Calculate running balance
        $runningBalance = $saldoAwal;
        $transaksiData = [];

        foreach ($transaksi as $t) {
            $runningBalance += $t['masuk'] - $t['keluar'];
            $t['saldo'] = $runningBalance;
            $transaksiData[] = $t;
        }

        // Summary for this month
        $totalMasuk = $pemasukan->sum('masuk');
        $totalKeluar = $pengeluaran->sum('keluar');
        $saldoAkhir = $saldoAwal + $totalMasuk - $totalKeluar;

        return view('admin.kas.index', compact(
            'transaksiData',
            'saldoAwal',
            'saldoAkhir',
            'totalMasuk',
            'totalKeluar',
            'totalPerJenisIuran',
            'totalMasukDenda',
            'bulan',
            'tahun',
            'sumber',
            'jenisIuranList'
        ));
    }

    /**
     * Calculate saldo awal before the selected month
     */
    private function calculateSaldoAwal(int $bulan, int $tahun): float
    {
        // Total Pemasukan from Iuran before month
        $pemasukanIuran = Iuran::where('status', 'lunas')
            ->where(function ($q) use ($bulan, $tahun) {
                $q->where('tahun', '<', $tahun)
                    ->orWhere(function ($q2) use ($bulan, $tahun) {
                        $q2->where('tahun', $tahun)
                            ->where('bulan', '<', $bulan);
                    });
            })->sum('nominal');

        // Total Pemasukan from Denda Ronda (masuk kas) before month
        $startOfMonth = Carbon::create($tahun, $bulan, 1)->startOfMonth();
        $pemasukanDenda = DendaRonda::where('status', 'lunas')
            ->where('penggunaan', 'kas')
            ->where('metode_bayar', 'uang')
            ->where('tanggal_bayar', '<', $startOfMonth)
            ->sum('nominal');

        // Total Pengeluaran before month
        $pengeluaranAwal = Pengeluaran::where(function ($q) use ($bulan, $tahun) {
            $q->whereYear('tanggal', '<', $tahun)
                ->orWhere(function ($q2) use ($bulan, $tahun) {
                    $q2->whereYear('tanggal', $tahun)
                        ->whereMonth('tanggal', '<', $bulan);
                });
        })->sum('nominal');

        return $pemasukanIuran + $pemasukanDenda - $pengeluaranAwal;
    }

    /**
     * Get Iuran data for the selected month
     */
    private function getIuranData(int $bulan, int $tahun, ?int $jenisIuranId = null)
    {
        $query = Iuran::with('jenisIuran', 'kartuKeluarga.kepalaKeluarga')
            ->where('status', 'lunas')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun);

        if ($jenisIuranId) {
            $query->where('jenis_iuran_id', $jenisIuranId);
        }

        return $query->get()
            ->map(function ($item) {
                return [
                    'tanggal' => $item->tanggal_bayar,
                    'keterangan' => 'Iuran ' . ($item->jenisIuran->nama ?? '-') . ' - ' . ($item->kartuKeluarga?->kepalaKeluarga?->nama ?? $item->kartuKeluarga?->no_kk ?? 'Warga/KK Terhapus'),
                    'masuk' => $item->nominal,
                    'keluar' => 0,
                    'type' => 'masuk',
                    'sumber' => 'iuran',
                    'sumber_label' => $item->jenisIuran->nama ?? 'Iuran',
                    'jenis_iuran_id' => $item->jenis_iuran_id,
                    'original' => $item
                ];
            });
    }

    /**
     * Get Denda Ronda data for the selected month (only those that go to kas)
     */
    private function getDendaRondaData(int $bulan, int $tahun)
    {
        return DendaRonda::with('warga', 'kehadiranRonda')
            ->where('status', 'lunas')
            ->where('penggunaan', 'kas')
            ->where('metode_bayar', 'uang')
            ->whereYear('tanggal_bayar', $tahun)
            ->whereMonth('tanggal_bayar', $bulan)
            ->get()
            ->map(function ($item) {
                $tanggalKehadiran = $item->kehadiranRonda?->tanggal?->format('d/m/Y') ?? '-';
                return [
                    'tanggal' => $item->tanggal_bayar,
                    'keterangan' => 'Denda Ronda - ' . ($item->warga?->nama ?? 'Warga Terhapus') . ' (Kehadiran: ' . $tanggalKehadiran . ')',
                    'masuk' => $item->nominal,
                    'keluar' => 0,
                    'type' => 'masuk',
                    'sumber' => 'denda_ronda',
                    'sumber_label' => 'Denda Ronda',
                    'jenis_iuran_id' => null,
                    'original' => $item
                ];
            });
    }

    /**
     * Get Pengeluaran data for the selected month
     */
    private function getPengeluaranData(int $bulan, int $tahun, ?string $sumber = null)
    {
        $query = Pengeluaran::whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan);

        // Filter by sumber_dana if specific source is selected
        if ($sumber && $sumber !== 'semua') {
            $query->where('sumber_dana', $sumber);
        }

        return $query->get()
            ->map(function ($item) {
                return [
                    'tanggal' => $item->tanggal,
                    'keterangan' => $item->judul . ' (' . $item->kategori . ')',
                    'masuk' => 0,
                    'keluar' => $item->nominal,
                    'type' => 'keluar',
                    'sumber' => 'pengeluaran',
                    'sumber_label' => 'Pengeluaran - ' . $item->sumber_dana_label,
                    'sumber_dana' => $item->sumber_dana,
                    'jenis_iuran_id' => null,
                    'original' => $item
                ];
            });
    }

    /**
     * Export kas data to Excel
     */
    public function export(Request $request)
    {
        $bulan = (int) $request->get('bulan', Carbon::now()->month);
        $tahun = (int) $request->get('tahun', Carbon::now()->year);
        $sumber = $request->get('sumber', 'semua');

        $namaBulan = Carbon::create()->month($bulan)->isoFormat('MMMM');
        $filename = "Buku_Kas_{$namaBulan}_{$tahun}.xlsx";

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\KasExport($bulan, $tahun, $sumber),
            $filename
        );
    }

    /**
     * Export kas data to PDF
     */
    public function exportPdf(Request $request)
    {
        $bulan = (int) $request->get('bulan', Carbon::now()->month);
        $tahun = (int) $request->get('tahun', Carbon::now()->year);
        $sumber = $request->get('sumber', 'semua');

        // Get all jenis iuran for label
        $jenisIuranList = JenisIuran::where('is_active', true)->orderBy('nama')->get();

        // Calculate Saldo Awal
        $saldoAwal = $this->calculateSaldoAwal($bulan, $tahun);

        // Determine if filtering by specific jenis iuran
        $jenisIuranId = null;
        $sumberLabel = 'Semua Sumber';
        if (str_starts_with($sumber, 'iuran_')) {
            $jenisIuranId = (int) str_replace('iuran_', '', $sumber);
            $jenis = $jenisIuranList->where('id', $jenisIuranId)->first();
            $sumberLabel = $jenis ? $jenis->nama : 'Iuran';
        } elseif ($sumber === 'denda_ronda') {
            $sumberLabel = 'Denda Ronda';
        }

        // Get transactions
        $pemasukan = collect();
        $breakdownPemasukan = [];

        // Pemasukan dari Iuran
        if ($sumber === 'semua' || str_starts_with($sumber, 'iuran_')) {
            $iuranData = $this->getIuranData($bulan, $tahun, $jenisIuranId);
            $pemasukan = $pemasukan->concat($iuranData);

            // Build breakdown
            if ($sumber === 'semua') {
                foreach ($jenisIuranList as $jenis) {
                    $total = $iuranData->where('jenis_iuran_id', $jenis->id)->sum('masuk');
                    if ($total > 0) {
                        $breakdownPemasukan[] = ['label' => $jenis->nama, 'nominal' => $total];
                    }
                }
            }
        }

        // Pemasukan dari Denda Ronda
        if ($sumber === 'semua' || $sumber === 'denda_ronda') {
            $dendaData = $this->getDendaRondaData($bulan, $tahun);
            $pemasukan = $pemasukan->concat($dendaData);

            if ($sumber === 'semua' && $dendaData->sum('masuk') > 0) {
                $breakdownPemasukan[] = ['label' => 'Denda Ronda', 'nominal' => $dendaData->sum('masuk')];
            }
        }

        // Pengeluaran (filtered by sumber_dana)
        $pengeluaran = $this->getPengeluaranData($bulan, $tahun, $sumber);

        // Merge and Sort
        $transaksi = $pemasukan->concat($pengeluaran)->sortBy('tanggal');

        // Calculate running balance
        $runningBalance = $saldoAwal;
        $transaksiData = [];

        foreach ($transaksi as $t) {
            $runningBalance += $t['masuk'] - $t['keluar'];
            $t['saldo'] = $runningBalance;
            $transaksiData[] = $t;
        }

        // Summary
        $totalMasuk = $pemasukan->sum('masuk');
        $totalKeluar = $pengeluaran->sum('keluar');
        $saldoAkhir = $saldoAwal + $totalMasuk - $totalKeluar;

        // Periode string
        $namaBulan = Carbon::create()->month($bulan)->isoFormat('MMMM');
        $periode = $namaBulan . ' ' . $tahun;

        // Get settings
        $settings = \App\Models\Setting::getGroup('general');

        $pdfData = [
            'transaksiData' => $transaksiData,
            'saldoAwal' => $saldoAwal,
            'saldoAkhir' => $saldoAkhir,
            'totalMasuk' => $totalMasuk,
            'totalKeluar' => $totalKeluar,
            'breakdownPemasukan' => $breakdownPemasukan,
            'periode' => $periode,
            'sumberLabel' => $sumberLabel,
            'settings' => $settings,
            'generatedAt' => Carbon::now()->format('d/m/Y H:i'),
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.kas.pdf', $pdfData);
        $pdf->setPaper('a4', 'landscape');

        $filename = "Buku_Kas_{$namaBulan}_{$tahun}.pdf";

        return $pdf->download($filename);
    }
}
