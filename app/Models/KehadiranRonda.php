<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class KehadiranRonda extends Model
{
    protected $table = 'kehadiran_ronda';

    protected $fillable = [
        'anggota_ronda_id',
        'tanggal',
        'status',
        'waktu_hadir',
        'keterangan',
        'pindah_ke_tanggal',
        'status_pengganti',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'waktu_hadir' => 'datetime',
        'pindah_ke_tanggal' => 'date',
    ];

    public function anggotaRonda(): BelongsTo
    {
        return $this->belongsTo(AnggotaRonda::class, 'anggota_ronda_id');
    }

    public function denda(): HasOne
    {
        return $this->hasOne(DendaRonda::class, 'kehadiran_ronda_id');
    }

    // Helper: Get status label
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'hadir' => 'Hadir',
            'alpa' => 'Alpa',
            'izin' => 'Izin',
            'sakit' => 'Sakit',
            'pindah' => 'Pindah Jadwal',
            default => '-',
        };
    }

    // Helper: Get status color
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'hadir' => 'green',
            'alpa' => 'red',
            'izin' => 'yellow',
            'sakit' => 'blue',
            'pindah' => 'purple',
            default => 'gray',
        };
    }

    // Helper: Check if ronda pengganti has been completed
    public function isPindahSelesai(): bool
    {
        return $this->status === 'pindah' && $this->status_pengganti === 'selesai';
    }

    // Helper: Get status pengganti label
    public function getStatusPenggantiLabelAttribute(): string
    {
        return match ($this->status_pengganti) {
            'belum' => 'Belum Dilaksanakan',
            'selesai' => 'Sudah Dilaksanakan',
            default => '-',
        };
    }
}
