<?php

namespace App\Http\Controllers;

use App\Models\Iuran;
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

        // Calculate Saldo Awal (before start of selected month)
        // Total Pemasukan before month
        $pemasukanAwal = Iuran::where('status', 'lunas')
            ->where(function ($q) use ($bulan, $tahun) {
                $q->where('tahun', '<', $tahun)
                    ->orWhere(function ($q2) use ($bulan, $tahun) {
                        $q2->where('tahun', $tahun)
                            ->where('bulan', '<', $bulan);
                    });
            })->sum('nominal');

        // Total Pengeluaran before month
        $pengeluaranAwal = Pengeluaran::where(function ($q) use ($bulan, $tahun) {
            $q->whereYear('tanggal', '<', $tahun)
                ->orWhere(function ($q2) use ($bulan, $tahun) {
                    $q2->whereYear('tanggal', $tahun)
                        ->whereMonth('tanggal', '<', $bulan);
                });
        })->sum('nominal');

        $saldoAwal = $pemasukanAwal - $pengeluaranAwal;

        // Get transactions for the selected month
        // Pemasukan (Iuran)
        $pemasukan = Iuran::with('jenisIuran', 'kartuKeluarga.kepalaKeluarga')
            ->where('status', 'lunas')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->get()
            ->map(function ($item) {
                return [
                    'tanggal' => $item->tanggal_bayar,
                    'keterangan' => 'Iuran ' . ($item->jenisIuran->nama ?? '-') . ' - ' . ($item->kartuKeluarga?->kepalaKeluarga?->nama ?? $item->kartuKeluarga?->no_kk ?? 'Warga/KK Terhapus'),
                    'masuk' => $item->nominal,
                    'keluar' => 0,
                    'type' => 'masuk',
                    'original' => $item
                ];
            });

        // Pengeluaran
        $pengeluaran = Pengeluaran::whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->get()
            ->map(function ($item) {
                return [
                    'tanggal' => $item->tanggal,
                    'keterangan' => $item->judul . ' (' . $item->kategori . ')',
                    'masuk' => 0,
                    'keluar' => $item->nominal,
                    'type' => 'keluar',
                    'original' => $item
                ];
            });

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
            'bulan',
            'tahun'
        ));
    }
}
