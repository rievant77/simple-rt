<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use App\Models\Iuran;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index()
    {
        // 1. Demografi Stats
        $totalWarga = Warga::count();
        $totalL = Warga::where('jenis_kelamin', 'L')->count();
        $totalP = Warga::where('jenis_kelamin', 'P')->count();

        $balita = Warga::all()->filter(fn($w) => $w->usia <= 5)->count();
        $lansia = Warga::all()->filter(fn($w) => $w->usia >= 60)->count();
        $remaja = Warga::all()->filter(fn($w) => $w->usia >= 12 && $w->usia <= 17)->count();
        $dewasa = Warga::all()->filter(fn($w) => $w->usia > 17 && $w->usia < 60)->count();

        // 2. Financial Stats (This Year)
        $year = Carbon::now()->year;

        // Income per month
        $pemasukanBulanan = Iuran::select(
            DB::raw('bulan'),
            DB::raw('SUM(nominal) as total')
        )
            ->where('tahun', $year)
            ->where('status', 'lunas')
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan')
            ->toArray();

        // Expenses per month
        $pengeluaranBulanan = Pengeluaran::select(
            DB::raw('MONTH(tanggal) as bulan'),
            DB::raw('SUM(nominal) as total')
        )
            ->whereYear('tanggal', $year)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan')
            ->toArray();

        // Fill missing months with 0
        $chartLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'];
        $incomeData = [];
        $expenseData = [];

        for ($i = 1; $i <= 12; $i++) {
            $incomeData[] = $pemasukanBulanan[$i] ?? 0;
            $expenseData[] = $pengeluaranBulanan[$i] ?? 0;
        }

        // 3. Status Stats - using actual database values
        $menikah = Warga::where('status_kawin', 'kawin')->count();
        $belumMenikah = Warga::where('status_kawin', 'belum_kawin')->count();
        $ceraiHidup = Warga::where('status_kawin', 'cerai_hidup')->count();
        $ceraiMati = Warga::where('status_kawin', 'cerai_mati')->count();

        return view('admin.laporan.index', compact(
            'totalWarga',
            'totalL',
            'totalP',
            'balita',
            'lansia',
            'remaja',
            'dewasa',
            'chartLabels',
            'incomeData',
            'expenseData',
            'menikah',
            'belumMenikah',
            'ceraiHidup',
            'ceraiMati'
        ));
    }

    public function export($type)
    {
        // Determine what to export based on type
        switch ($type) {
            case 'warga':
                // Logic for citizen export
                break;
            case 'keuangan':
                // Logic for finance export
                break;
        }
        return back()->with('info', 'Export fitur ini belum diimplementasikan sepenuhnya.');
    }
}
