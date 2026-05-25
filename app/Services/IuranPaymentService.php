<?php

namespace App\Services;

use App\Models\Iuran;
use App\Models\IuranPembayaran;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class IuranPaymentService
{
    public function applyPayment(
        Iuran $targetIuran,
        float $amount,
        ?Carbon $paidAt = null,
        ?string $note = null,
        ?int $userId = null
    ): array {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Nominal pembayaran harus lebih besar dari 0.');
        }

        return DB::transaction(function () use ($targetIuran, $amount, $paidAt, $note, $userId): array {
            $remaining = (float) $amount;
            $paidAt = $paidAt ?? Carbon::now();
            $allocated = [];
            $createdNextCount = 0;
            $hops = 0;
            $maxHops = 240;

            $current = Iuran::with('jenisIuran')
                ->lockForUpdate()
                ->findOrFail($targetIuran->id);

            while ($remaining > 0) {
                if ($hops++ >= $maxHops) {
                    break;
                }

                if ((float) $current->nominal <= 0) {
                    break;
                }

                $due = max(0, (float) $current->nominal - (float) $current->terbayar);

                if ($due <= 0) {
                    [$nextIuran, $created] = $this->findOrCreateNextIuran($current);
                    if ($nextIuran->id === $current->id) {
                        break;
                    }
                    $createdNextCount += $created ? 1 : 0;
                    $current = $nextIuran;
                    continue;
                }

                $applied = min($due, $remaining);
                $newPaid = (float) $current->terbayar + $applied;

                $current->terbayar = $newPaid;
                $current->status = $newPaid >= (float) $current->nominal ? 'lunas' : 'belum_bayar';
                $current->tanggal_bayar = $paidAt;
                $current->save();

                IuranPembayaran::create([
                    'iuran_id' => $current->id,
                    'iuran_referensi_id' => $targetIuran->id,
                    'jumlah' => $applied,
                    'tanggal_bayar' => $paidAt->toDateString(),
                    'catatan' => $note,
                    'dibuat_oleh' => $userId,
                ]);

                $allocated[] = [
                    'iuran_id' => $current->id,
                    'periode' => $this->formatPeriodeLabel($current),
                    'jumlah' => $applied,
                    'sisa_setelah_alokasi' => max(0, (float) $current->nominal - (float) $current->terbayar),
                    'status' => $current->status,
                ];

                $remaining -= $applied;
            }

            return [
                'requested_amount' => $amount,
                'allocated_amount' => $amount - $remaining,
                'remaining_amount' => $remaining,
                'created_next_iuran' => $createdNextCount,
                'allocations' => $allocated,
            ];
        });
    }

    private function findOrCreateNextIuran(Iuran $fromIuran): array
    {
        $periode = $fromIuran->jenisIuran->periode;
        $bulan = (int) $fromIuran->bulan;
        $tahun = (int) $fromIuran->tahun;
        $minggu = (int) $fromIuran->minggu;
        $tanggal = $fromIuran->tanggal ? Carbon::parse($fromIuran->tanggal) : null;

        if ($periode === 'hari') {
            $baseDate = $tanggal ?? Carbon::create($tahun, $bulan, 1);
            $nextDate = $baseDate->copy()->addDay();

            $payload = [
                'bulan' => $nextDate->month,
                'tahun' => $nextDate->year,
                'minggu' => 0,
                'tanggal' => $nextDate->toDateString(),
            ];
        } elseif ($periode === 'minggu') {
            $nextMinggu = $minggu >= 5 ? 1 : max(1, $minggu + 1);
            $baseMonthDate = Carbon::create($tahun, $bulan, 1);
            if ($minggu >= 5) {
                $baseMonthDate->addMonth();
            }

            $payload = [
                'bulan' => $baseMonthDate->month,
                'tahun' => $baseMonthDate->year,
                'minggu' => $nextMinggu,
                'tanggal' => null,
            ];
        } else {
            $nextMonth = Carbon::create($tahun, $bulan, 1)->addMonth();
            $payload = [
                'bulan' => $nextMonth->month,
                'tahun' => $nextMonth->year,
                'minggu' => 0,
                'tanggal' => null,
            ];
        }

        $query = Iuran::with('jenisIuran')
            ->where('kartu_keluarga_id', $fromIuran->kartu_keluarga_id)
            ->where('jenis_iuran_id', $fromIuran->jenis_iuran_id)
            ->where('bulan', $payload['bulan'])
            ->where('tahun', $payload['tahun'])
            ->where('minggu', $payload['minggu']);

        if ($payload['tanggal']) {
            $query->whereDate('tanggal', $payload['tanggal']);
        } else {
            $query->whereNull('tanggal');
        }

        $existing = $query->lockForUpdate()->first();
        if ($existing) {
            return [$existing, false];
        }

        $created = Iuran::create([
            'kartu_keluarga_id' => $fromIuran->kartu_keluarga_id,
            'jenis_iuran_id' => $fromIuran->jenis_iuran_id,
            'bulan' => $payload['bulan'],
            'tahun' => $payload['tahun'],
            'minggu' => $payload['minggu'],
            'tanggal' => $payload['tanggal'],
            'nominal' => $fromIuran->jenisIuran->nominal,
            'terbayar' => 0,
            'status' => 'belum_bayar',
            'tanggal_bayar' => null,
            'catatan' => 'Dibuat otomatis dari pembayaran di muka',
        ]);

        $created->load('jenisIuran');

        return [$created, true];
    }

    private function formatPeriodeLabel(Iuran $iuran): string
    {
        $periode = $iuran->jenisIuran->periode;

        if ($periode === 'hari') {
            return $iuran->tanggal ? Carbon::parse($iuran->tanggal)->format('Y-m-d') : '-';
        }

        if ($periode === 'minggu') {
            return sprintf('Minggu %d %02d/%d', $iuran->minggu, $iuran->bulan, $iuran->tahun);
        }

        return sprintf('%02d/%d', $iuran->bulan, $iuran->tahun);
    }
}
