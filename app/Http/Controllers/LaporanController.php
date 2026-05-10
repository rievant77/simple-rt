<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use App\Models\KartuKeluarga;
use App\Models\Iuran;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;

// Excel Exports
use App\Exports\WargaExport;
use App\Exports\KartuKeluargaExport;
use App\Exports\DptExport;
use App\Exports\Laporan\LaporanDemografiExport;
use App\Exports\Laporan\LaporanGenderExport;
use App\Exports\Laporan\LaporanBalitaExport;
use App\Exports\Laporan\LaporanLansiaExport;
use App\Exports\Laporan\LaporanJandaDudaExport;
use App\Exports\Laporan\LaporanPernikahanExport;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Get selected year (default to current year)
        $selectedYear = $request->get('tahun', Carbon::now()->year);
        $availableYears = $this->getAvailableYears();

        // 1. Demografi Stats
        $totalWarga = Warga::count();
        $totalL = Warga::where('jenis_kelamin', 'L')->count();
        $totalP = Warga::where('jenis_kelamin', 'P')->count();

        $wargaAll = Warga::all();
        $balita = $wargaAll->filter(fn($w) => $w->usia <= 5)->count();
        $lansia = $wargaAll->filter(fn($w) => $w->usia >= 60)->count();
        $remaja = $wargaAll->filter(fn($w) => $w->usia >= 12 && $w->usia <= 17)->count();
        $dewasa = $wargaAll->filter(fn($w) => $w->usia > 17 && $w->usia < 60)->count();

        // Janda/Duda count
        $jandaDuda = Warga::whereIn('status_kawin', ['cerai_hidup', 'cerai_mati'])
            ->orWhere('is_janda_duda', true)
            ->count();

        // Total KK
        $totalKK = KartuKeluarga::count();

        // DPT count (eligible voters: age >= 17 or married, status tetap)
        $minDate = Carbon::now()->subYears(17)->format('Y-m-d');
        $totalDpt = Warga::where(function ($q) use ($minDate) {
            $q->whereDate('tanggal_lahir', '<=', $minDate)
                ->orWhereIn('status_kawin', ['kawin', 'cerai_hidup', 'cerai_mati']);
        })->where('status_tinggal', 'tetap')->count();

        // 2. Financial Stats (Selected Year)
        $year = $selectedYear;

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

        // Income breakdown per Jenis Iuran
        $pemasukanPerJenis = Iuran::with('jenisIuran')
            ->select(
                'jenis_iuran_id',
                DB::raw('SUM(nominal) as total'),
                DB::raw('COUNT(*) as count')
            )
            ->where('tahun', $year)
            ->where('status', 'lunas')
            ->groupBy('jenis_iuran_id')
            ->get();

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
            'jandaDuda',
            'totalKK',
            'totalDpt',
            'chartLabels',
            'incomeData',
            'expenseData',
            'menikah',
            'belumMenikah',
            'ceraiHidup',
            'ceraiMati',
            'selectedYear',
            'availableYears',
            'pemasukanPerJenis'
        ));
    }

    /**
     * Get available years from financial data
     */
    private function getAvailableYears(): array
    {
        $iuranYears = Iuran::select('tahun')->distinct()->pluck('tahun')->toArray();
        $pengeluaranYears = Pengeluaran::selectRaw('YEAR(tanggal) as tahun')
            ->distinct()
            ->pluck('tahun')
            ->toArray();

        $years = array_unique(array_merge($iuranYears, $pengeluaranYears));
        rsort($years);

        // Ensure current year is included
        $currentYear = Carbon::now()->year;
        if (!in_array($currentYear, $years)) {
            array_unshift($years, $currentYear);
        }

        return $years;
    }

    /**
     * Export laporan based on type and format
     */
    public function export(string $type, string $format)
    {
        $settings = \App\Models\Setting::getGroup('surat');

        try {
            // Validate format
            if (!in_array($format, ['excel', 'pdf'])) {
                return back()->with('error', 'Format export tidak valid.');
            }

            // Route to appropriate export method
            return match ($type) {
                'warga' => $this->exportWarga($format, $settings),
                'kk' => $this->exportKK($format, $settings),
                'dpt' => $this->exportDpt($format, $settings),
                'demografi' => $this->exportDemografi($format, $settings),
                'gender' => $this->exportGender($format, $settings),
                'balita' => $this->exportBalita($format, $settings),
                'lansia' => $this->exportLansia($format, $settings),
                'janda-duda' => $this->exportJandaDuda($format, $settings),
                'pernikahan' => $this->exportPernikahan($format, $settings),
                default => back()->with('error', 'Jenis laporan tidak ditemukan.')
            };
        } catch (\Exception $e) {
            Log::error('Export error: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat mengekspor data.');
        }
    }

    /**
     * Export Data Warga
     */
    private function exportWarga(string $format, array $settings)
    {
        if ($format === 'excel') {
            return Excel::download(new WargaExport, 'data-warga-' . date('Y-m-d') . '.xlsx');
        }

        $warga = Warga::with('kartuKeluarga')
            ->orderBy('nama_depan')
            ->orderBy('nama_belakang')
            ->get();

        $pdf = Pdf::loadView('exports.warga-pdf', compact('warga', 'settings'));
        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('data-warga-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Export Data Kartu Keluarga
     */
    private function exportKK(string $format, array $settings)
    {
        if ($format === 'excel') {
            return Excel::download(new KartuKeluargaExport, 'data-kk-' . date('Y-m-d') . '.xlsx');
        }

        $kartuKeluarga = KartuKeluarga::with('anggota')->orderBy('no_kk')->get();

        $pdf = Pdf::loadView('exports.kk-pdf', compact('kartuKeluarga', 'settings'));
        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('data-kk-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Export Data Pemilih (DPT)
     */
    private function exportDpt(string $format, array $settings)
    {
        if ($format === 'excel') {
            return Excel::download(new DptExport, 'data-dpt-' . date('Y-m-d') . '.xlsx');
        }

        $minDate = Carbon::now()->subYears(17)->format('Y-m-d');
        $warga = Warga::with('kartuKeluarga')
            ->where(function ($q) use ($minDate) {
                $q->whereDate('tanggal_lahir', '<=', $minDate)
                    ->orWhereIn('status_kawin', ['kawin', 'cerai_hidup', 'cerai_mati']);
            })
            ->where('status_tinggal', 'tetap')
            ->orderBy('nama_depan')
            ->get();

        $pdf = Pdf::loadView('exports.laporan.dpt-pdf', compact('warga', 'settings'));
        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('data-dpt-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Export Demografi Usia
     */
    private function exportDemografi(string $format, array $settings)
    {
        if ($format === 'excel') {
            return Excel::download(new LaporanDemografiExport, 'laporan-demografi-' . date('Y-m-d') . '.xlsx');
        }

        $wargaAll = Warga::all();
        $total = $wargaAll->count();

        $data = [
            ['kategori' => 'Balita (0-5 tahun)', 'jumlah' => $wargaAll->filter(fn($w) => $w->usia <= 5)->count()],
            ['kategori' => 'Anak-anak (6-11 tahun)', 'jumlah' => $wargaAll->filter(fn($w) => $w->usia > 5 && $w->usia <= 11)->count()],
            ['kategori' => 'Remaja (12-17 tahun)', 'jumlah' => $wargaAll->filter(fn($w) => $w->usia >= 12 && $w->usia <= 17)->count()],
            ['kategori' => 'Dewasa (18-59 tahun)', 'jumlah' => $wargaAll->filter(fn($w) => $w->usia > 17 && $w->usia < 60)->count()],
            ['kategori' => 'Lansia (60+ tahun)', 'jumlah' => $wargaAll->filter(fn($w) => $w->usia >= 60)->count()],
        ];

        foreach ($data as &$item) {
            $item['persentase'] = $total > 0 ? round(($item['jumlah'] / $total) * 100, 1) : 0;
        }

        $pdf = Pdf::loadView('exports.laporan.demografi-pdf', compact('data', 'total', 'settings'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('laporan-demografi-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Export Gender (Laki-laki/Perempuan)
     */
    private function exportGender(string $format, array $settings)
    {
        if ($format === 'excel') {
            return Excel::download(new LaporanGenderExport, 'laporan-gender-' . date('Y-m-d') . '.xlsx');
        }

        $total = Warga::count();
        $lakilaki = Warga::where('jenis_kelamin', 'L')->count();
        $perempuan = Warga::where('jenis_kelamin', 'P')->count();

        $data = [
            ['kategori' => 'Laki-laki', 'jumlah' => $lakilaki, 'persentase' => $total > 0 ? round(($lakilaki / $total) * 100, 1) : 0],
            ['kategori' => 'Perempuan', 'jumlah' => $perempuan, 'persentase' => $total > 0 ? round(($perempuan / $total) * 100, 1) : 0],
        ];

        $pdf = Pdf::loadView('exports.laporan.gender-pdf', compact('data', 'total', 'settings'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('laporan-gender-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Export Data Balita
     */
    private function exportBalita(string $format, array $settings)
    {
        if ($format === 'excel') {
            return Excel::download(new LaporanBalitaExport, 'data-balita-' . date('Y-m-d') . '.xlsx');
        }

        $warga = Warga::with('kartuKeluarga.anggota')
            ->get()
            ->filter(fn($w) => $w->usia <= 5)
            ->values();

        $pdf = Pdf::loadView('exports.laporan.balita-pdf', compact('warga', 'settings'));
        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('data-balita-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Export Data Lansia
     */
    private function exportLansia(string $format, array $settings)
    {
        if ($format === 'excel') {
            return Excel::download(new LaporanLansiaExport, 'data-lansia-' . date('Y-m-d') . '.xlsx');
        }

        $warga = Warga::with('kartuKeluarga')
            ->get()
            ->filter(fn($w) => $w->usia >= 60)
            ->values();

        $pdf = Pdf::loadView('exports.laporan.lansia-pdf', compact('warga', 'settings'));
        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('data-lansia-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Export Data Janda/Duda
     */
    private function exportJandaDuda(string $format, array $settings)
    {
        if ($format === 'excel') {
            return Excel::download(new LaporanJandaDudaExport, 'data-janda-duda-' . date('Y-m-d') . '.xlsx');
        }

        $warga = Warga::with('kartuKeluarga')
            ->where(function ($q) {
                $q->whereIn('status_kawin', ['cerai_hidup', 'cerai_mati'])
                    ->orWhere('is_janda_duda', true);
            })
            ->orderBy('nama_depan')
            ->get();

        $pdf = Pdf::loadView('exports.laporan.janda-duda-pdf', compact('warga', 'settings'));
        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('data-janda-duda-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Export Status Pernikahan
     */
    private function exportPernikahan(string $format, array $settings)
    {
        if ($format === 'excel') {
            return Excel::download(new LaporanPernikahanExport, 'laporan-pernikahan-' . date('Y-m-d') . '.xlsx');
        }

        $total = Warga::count();
        $data = [
            ['kategori' => 'Belum Kawin', 'jumlah' => Warga::where('status_kawin', 'belum_kawin')->count()],
            ['kategori' => 'Kawin', 'jumlah' => Warga::where('status_kawin', 'kawin')->count()],
            ['kategori' => 'Cerai Hidup', 'jumlah' => Warga::where('status_kawin', 'cerai_hidup')->count()],
            ['kategori' => 'Cerai Mati', 'jumlah' => Warga::where('status_kawin', 'cerai_mati')->count()],
        ];

        foreach ($data as &$item) {
            $item['persentase'] = $total > 0 ? round(($item['jumlah'] / $total) * 100, 1) : 0;
        }

        $pdf = Pdf::loadView('exports.laporan.pernikahan-pdf', compact('data', 'total', 'settings'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('laporan-pernikahan-' . date('Y-m-d') . '.pdf');
    }
}
