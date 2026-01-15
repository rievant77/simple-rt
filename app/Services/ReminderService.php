<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use App\Models\Iuran;
use App\Models\Surat;
use App\Models\KartuKeluarga;
use Carbon\Carbon;

class ReminderService
{
    /**
     * Generate tunggakan (unpaid dues) reminders.
     * This should be called via a scheduled command.
     */
    public function generateTunggakanReminders(): int
    {
        $bulan = Carbon::now()->month;
        $tahun = Carbon::now()->year;

        // Get all KK with unpaid iuran for current month
        $tunggakanKK = KartuKeluarga::whereHas('iuran', function ($query) use ($bulan, $tahun) {
            $query->where('bulan', $bulan)
                ->where('tahun', $tahun)
                ->where('status', 'belum_bayar');
        })->with(['kepalaKeluarga', 'iuran' => function ($query) use ($bulan, $tahun) {
            $query->where('bulan', $bulan)
                ->where('tahun', $tahun)
                ->where('status', 'belum_bayar');
        }])->get();

        if ($tunggakanKK->isEmpty()) {
            return 0;
        }

        // Notify bendahara and superuser
        $usersToNotify = User::whereIn('role', ['bendahara', 'superuser'])->get();

        $totalTunggakan = $tunggakanKK->sum(function ($kk) {
            return $kk->iuran->sum('nominal');
        });

        $message = sprintf(
            'Terdapat %d KK dengan tunggakan iuran bulan %s %d. Total: Rp %s',
            $tunggakanKK->count(),
            Carbon::create()->month($bulan)->translatedFormat('F'),
            $tahun,
            number_format($totalTunggakan, 0, ',', '.')
        );

        $count = 0;
        foreach ($usersToNotify as $user) {
            Notification::notify(
                $user->id,
                'Reminder Tunggakan Iuran',
                $message,
                'warning',
                route('iuran.index', ['bulan' => $bulan, 'tahun' => $tahun, 'status' => 'belum_bayar']),
                'fa-money-bill-wave'
            );
            $count++;
        }

        return $count;
    }

    /**
     * Generate pending surat approval reminders.
     */
    public function generateSuratApprovalReminders(): int
    {
        $pendingSurat = Surat::where('status', 'menunggu_approval')
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->count();

        if ($pendingSurat === 0) {
            return 0;
        }

        // Notify ketua_rt and superuser (those who can approve)
        $usersToNotify = User::whereIn('role', ['ketua_rt', 'superuser'])->get();

        $message = sprintf(
            'Terdapat %d surat menunggu persetujuan Anda.',
            $pendingSurat
        );

        $count = 0;
        foreach ($usersToNotify as $user) {
            Notification::notify(
                $user->id,
                'Surat Menunggu Approval',
                $message,
                'info',
                route('surat.index', ['status' => 'pending']),
                'fa-envelope'
            );
            $count++;
        }

        return $count;
    }

    /**
     * Generate bantuan expiring reminders.
     */
    public function generateBantuanExpiringReminders(): int
    {
        $bulan = Carbon::now()->month;
        $tahun = Carbon::now()->year;

        // Find bantuan that will expire this month
        $expiringBantuan = \App\Models\Bantuan::where('status', 'aktif')
            ->where('bulan_selesai', $bulan)
            ->where('tahun_selesai', $tahun)
            ->with('warga')
            ->get();

        if ($expiringBantuan->isEmpty()) {
            return 0;
        }

        // Notify sekretaris and superuser
        $usersToNotify = User::whereIn('role', ['sekretaris', 'superuser'])->get();

        $message = sprintf(
            '%d penerima bantuan akan berakhir masa aktifnya bulan ini.',
            $expiringBantuan->count()
        );

        $count = 0;
        foreach ($usersToNotify as $user) {
            Notification::notify(
                $user->id,
                'Bantuan Akan Berakhir',
                $message,
                'warning',
                route('bantuan.index'),
                'fa-hand-holding-heart'
            );
            $count++;
        }

        return $count;
    }

    /**
     * Run all reminders.
     */
    public function runAllReminders(): array
    {
        return [
            'tunggakan' => $this->generateTunggakanReminders(),
            'surat_approval' => $this->generateSuratApprovalReminders(),
            'bantuan_expiring' => $this->generateBantuanExpiringReminders(),
        ];
    }
}
