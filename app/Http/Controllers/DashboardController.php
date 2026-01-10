<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use App\Models\KartuKeluarga;
use App\Models\Iuran;
use App\Models\Pengeluaran;
use App\Models\Surat;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Summary Statistics
        $totalWarga = Warga::count();
        $totalKK = KartuKeluarga::count();

        // Calculate saldo kas
        $totalIuran = Iuran::where('status', 'lunas')->sum('nominal');
        $totalPengeluaran = Pengeluaran::sum('nominal');
        $saldoKas = $totalIuran - $totalPengeluaran;

        // Tunggakan (warga belum bayar bulan ini)
        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;
        $tunggakan = Iuran::where('bulan', $bulanIni)
            ->where('tahun', $tahunIni)
            ->where('status', 'belum_bayar')
            ->count();

        // Warga menunggak
        $wargaMenunggak = KartuKeluarga::whereHas('iuran', function ($q) use ($bulanIni, $tahunIni) {
            $q->where('status', 'belum_bayar')
                ->where('tahun', $tahunIni);
        })
            ->with('kepalaKeluarga')
            ->limit(5)
            ->get();

        // Aktivitas terbaru
        $aktivitas = collect();

        // Add recent iuran
        $recentIuran = Iuran::with('kartuKeluarga.kepalaKeluarga')
            ->where('status', 'lunas')
            ->orderBy('tanggal_bayar', 'desc')
            ->limit(3)
            ->get()
            ->map(fn($i) => [
                'type' => 'iuran',
                'icon' => 'fa-money-bill-wave',
                'color' => 'green',
                'message' => 'Iuran masuk: ' . ($i->kartuKeluarga->kepalaKeluarga->nama ?? 'N/A') . ' (Rp ' . number_format($i->nominal, 0, ',', '.') . ')',
                'date' => $i->tanggal_bayar,
            ]);

        // Add recent pengeluaran
        $recentPengeluaran = Pengeluaran::orderBy('tanggal', 'desc')
            ->limit(3)
            ->get()
            ->map(fn($p) => [
                'type' => 'pengeluaran',
                'icon' => 'fa-receipt',
                'color' => 'red',
                'message' => 'Pengeluaran: ' . $p->keterangan . ' (Rp ' . number_format($p->nominal, 0, ',', '.') . ')',
                'date' => $p->tanggal,
            ]);

        $aktivitas = $recentIuran->concat($recentPengeluaran)
            ->sortByDesc('date')
            ->take(5);

        // Demographic stats
        $lansia = Warga::whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) >= 60')->count();
        $balita = Warga::whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) <= 5')->count();
        $ibuHamil = Warga::where('kondisi_khusus', 'hamil')->count();
        $disabilitas = Warga::where('is_disabilitas', true)->count();

        return view('admin.dashboard', compact(
            'totalWarga',
            'totalKK',
            'saldoKas',
            'tunggakan',
            'wargaMenunggak',
            'aktivitas',
            'lansia',
            'balita',
            'ibuHamil',
            'disabilitas'
        ));
    }
}
