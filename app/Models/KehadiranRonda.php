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
    ];

    protected $casts = [
        'tanggal' => 'date',
        'waktu_hadir' => 'datetime',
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
            default => 'gray',
        };
    }
}
