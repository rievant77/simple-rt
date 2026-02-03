<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DendaRonda extends Model
{
    protected $table = 'denda_ronda';

    protected $fillable = [
        'kehadiran_ronda_id',
        'warga_id',
        'nominal',
        'status',
        'metode_bayar',
        'penggunaan',
        'tanggal_bayar',
        'keterangan',
    ];

    protected $casts = [
        'nominal' => 'decimal:2',
        'tanggal_bayar' => 'date',
    ];

    public function kehadiranRonda(): BelongsTo
    {
        return $this->belongsTo(KehadiranRonda::class, 'kehadiran_ronda_id');
    }

    public function warga(): BelongsTo
    {
        return $this->belongsTo(Warga::class, 'warga_id');
    }

    // Helper: Check if paid
    public function isLunas(): bool
    {
        return $this->status === 'lunas';
    }

    // Helper: Get status label
    public function getStatusLabelAttribute(): string
    {
        return $this->status === 'lunas' ? 'Lunas' : 'Belum Bayar';
    }

    // Helper: Get status color
    public function getStatusColorAttribute(): string
    {
        return $this->status === 'lunas' ? 'green' : 'red';
    }

    // Helper: Check if penggunaan is kas
    public function isForKas(): bool
    {
        return $this->penggunaan === 'kas';
    }

    // Helper: Get penggunaan label
    public function getPenggunaanLabelAttribute(): string
    {
        return match ($this->penggunaan) {
            'kas' => 'Masuk Kas',
            'kebutuhan_ronda' => 'Kebutuhan Ronda',
            default => '-',
        };
    }
}
