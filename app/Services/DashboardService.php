<?php

namespace App\Services;

use App\Models\Warga;
use App\Models\KartuKeluarga;
use App\Models\Iuran;
use App\Models\Pengeluaran;
use App\Models\Surat;
use App\Models\Bantuan;
use App\Models\DendaRonda;
use Carbon\Carbon;

class DashboardService
{
    /**
     * Get main statistics for dashboard cards.
     */
    public function getMainStats(): array
    {
        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;

        $totalIuran = Iuran::where('status', 'lunas')->sum('nominal');
        $totalDenda = DendaRonda::where('status', 'lunas')
            ->where('penggunaan', 'kas')
            ->where('metode_bayar', 'uang')
            ->sum('nominal');
        $totalPengeluaran = Pengeluaran::sum('nominal');

        $iuranBulanIni = Iuran::whereMonth('tanggal_bayar', $bulanIni)
            ->whereYear('tanggal_bayar', $tahunIni)
            ->where('status', 'lunas')
            ->sum('nominal');

        $dendaBulanIni = DendaRonda::whereMonth('tanggal_bayar', $bulanIni)
            ->whereYear('tanggal_bayar', $tahunIni)
            ->where('status', 'lunas')
            ->where('penggunaan', 'kas')
            ->where('metode_bayar', 'uang')
            ->sum('nominal');

        $pengeluaranBulanIni = Pengeluaran::whereMonth('tanggal', $bulanIni)
            ->whereYear('tanggal', $tahunIni)
            ->sum('nominal');

        return [
            'total_warga' => Warga::count(),
            'total_kk' => KartuKeluarga::count(),
            'saldo_kas' => ($totalIuran + $totalDenda) - $totalPengeluaran,
            'iuran_bulan_ini' => $iuranBulanIni + $dendaBulanIni,
            'pengeluaran_bulan_ini' => $pengeluaranBulanIni,
            'surat_pending' => Surat::where('status', 'menunggu_approval')->count(),
            'bantuan_aktif' => Bantuan::where('status', 'aktif')->count(),
        ];
    }

    /**
     * Get demographic statistics for charts.
     */
    public function getDemographics(): array
    {
        // Age distribution
        $ageGroups = [
            'Balita (0-5)' => Warga::whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) <= 5')->count(),
            'Anak (6-17)' => Warga::whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 6 AND 17')->count(),
            'Dewasa (18-59)' => Warga::whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 18 AND 59')->count(),
            'Lansia (60+)' => Warga::whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) >= 60')->count(),
        ];

        // Gender distribution
        $genderGroups = [
            'Laki-laki' => Warga::where('jenis_kelamin', 'L')->count(),
            'Perempuan' => Warga::where('jenis_kelamin', 'P')->count(),
        ];

        // Employment status
        $employmentGroups = [
            'Tetap' => Warga::where('status_pekerjaan', 'tetap')->count(),
            'Tidak Tetap' => Warga::where('status_pekerjaan', 'tidak_tetap')->count(),
            'Pengangguran' => Warga::where('status_pekerjaan', 'pengangguran')->count(),
        ];

        // Vulnerable groups
        $vulnerableGroups = [
            'Lansia' => Warga::whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) >= 60')->count(),
            'Balita' => Warga::whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) <= 5')->count(),
            'Ibu Hamil' => Warga::where('kondisi_khusus', 'hamil')->count(),
            'Disabilitas' => Warga::where('is_disabilitas', true)->count(),
            'Janda/Duda' => Warga::where('is_janda_duda', true)->count(),
        ];

        return [
            'age_groups' => $ageGroups,
            'gender_groups' => $genderGroups,
            'employment_groups' => $employmentGroups,
            'vulnerable_groups' => $vulnerableGroups,
        ];
    }

    /**
     * Get alerts/warnings for dashboard.
     */
    public function getAlerts(): array
    {
        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;

        $alerts = [];

        // Tunggakan alert
        $tunggakanCount = KartuKeluarga::whereHas('iuran', function ($q) use ($bulanIni, $tahunIni) {
            $q->where('status', 'belum_bayar')
                ->where('bulan', $bulanIni)
                ->where('tahun', $tahunIni);
        })->count();

        if ($tunggakanCount > 0) {
            $alerts[] = [
                'type' => 'warning',
                'icon' => 'bi-exclamation-triangle',
                'title' => 'Tunggakan Iuran',
                'message' => "{$tunggakanCount} KK belum bayar iuran bulan ini",
                'link' => route('laporan.keuangan.tunggakan', ['bulan' => $bulanIni, 'tahun' => $tahunIni]),
            ];
        }

        // Pending surat alert
        $pendingSurat = Surat::where('status', 'menunggu_approval')->count();
        if ($pendingSurat > 0) {
            $alerts[] = [
                'type' => 'info',
                'icon' => 'bi-envelope',
                'title' => 'Surat Pending',
                'message' => "{$pendingSurat} surat menunggu approval",
                'link' => route('surat.index'),
            ];
        }

        // Bantuan expiring alert
        $expiringBantuan = Bantuan::where('status', 'aktif')
            ->where('bulan_selesai', $bulanIni)
            ->where('tahun_selesai', $tahunIni)
            ->count();

        if ($expiringBantuan > 0) {
            $alerts[] = [
                'type' => 'warning',
                'icon' => 'bi-heart',
                'title' => 'Bantuan Berakhir',
                'message' => "{$expiringBantuan} bantuan akan berakhir bulan ini",
                'link' => route('bantuan.index'),
            ];
        }

        return $alerts;
    }

    /**
     * Get recent activities.
     */
    public function getRecentActivities(int $limit = 10): array
    {
        $activities = collect();

        // Recent iuran
        $recentIuran = Iuran::with('kartuKeluarga.kepalaKeluarga')
            ->where('status', 'lunas')
            ->orderBy('tanggal_bayar', 'desc')
            ->limit(5)
            ->get()
            ->map(fn($i) => [
                'type' => 'iuran',
                'icon' => 'bi-cash-stack',
                'color' => 'success',
                'message' => 'Iuran: ' . ($i->kartuKeluarga->kepalaKeluarga->nama ?? 'N/A'),
                'detail' => 'Rp ' . number_format($i->nominal, 0, ',', '.'),
                'date' => $i->tanggal_bayar,
            ]);

        // Recent pengeluaran
        $recentPengeluaran = Pengeluaran::orderBy('tanggal', 'desc')
            ->limit(5)
            ->get()
            ->map(fn($p) => [
                'type' => 'pengeluaran',
                'icon' => 'bi-receipt',
                'color' => 'danger',
                'message' => $p->judul ?? $p->keterangan,
                'detail' => 'Rp ' . number_format($p->nominal, 0, ',', '.'),
                'date' => $p->tanggal,
            ]);

        // Recent surat
        $recentSurat = Surat::with('warga')
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get()
            ->map(fn($s) => [
                'type' => 'surat',
                'icon' => 'bi-envelope-paper',
                'color' => 'primary',
                'message' => $s->jenis,
                'detail' => $s->warga?->nama ?? $s->subjek ?? 'Publik',
                'date' => $s->created_at,
            ]);

        return $recentIuran->concat($recentPengeluaran)
            ->concat($recentSurat)
            ->sortByDesc('date')
            ->take($limit)
            ->values()
            ->toArray();
    }

    /**
     * Get monthly financial trend for current year.
     */
    public function getMonthlyTrend(): array
    {
        $tahun = Carbon::now()->year;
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
            ];
        }

        return $data;
    }
}
