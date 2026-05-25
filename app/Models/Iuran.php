<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Iuran extends Model
{
    protected $table = 'iuran';

    protected $fillable = [
        'kartu_keluarga_id',
        'jenis_iuran_id',
        'bulan',
        'tahun',
        'minggu',
        'nominal',
        'terbayar',
        'status',
        'tanggal_bayar',
        'tanggal',
        'catatan',
    ];

    protected $casts = [
        'nominal' => 'decimal:0',
        'terbayar' => 'decimal:0',
        'tanggal_bayar' => 'date',
        'tanggal' => 'date',
    ];

    public function kartuKeluarga(): BelongsTo
    {
        return $this->belongsTo(KartuKeluarga::class, 'kartu_keluarga_id');
    }

    public function jenisIuran(): BelongsTo
    {
        return $this->belongsTo(JenisIuran::class, 'jenis_iuran_id');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(IuranPembayaran::class, 'iuran_id');
    }

    public function isLunas(): bool
    {
        return $this->status === 'lunas';
    }

    public function getSisaTagihanAttribute(): float
    {
        return max(0, (float) $this->nominal - (float) $this->terbayar);
    }
}
