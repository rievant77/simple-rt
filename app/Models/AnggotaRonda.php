<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AnggotaRonda extends Model
{
    protected $table = 'anggota_ronda';

    protected $fillable = [
        'jadwal_ronda_id',
        'warga_id',
        'hari_malam',
        'urutan',
        'is_piket',
    ];

    protected $casts = [
        'is_piket' => 'boolean',
    ];

    public function jadwalRonda(): BelongsTo
    {
        return $this->belongsTo(JadwalRonda::class, 'jadwal_ronda_id');
    }

    public function warga(): BelongsTo
    {
        return $this->belongsTo(Warga::class, 'warga_id');
    }

    public function kehadiran(): HasMany
    {
        return $this->hasMany(KehadiranRonda::class, 'anggota_ronda_id');
    }

    /**
     * Helper: Get nama untuk display
     * Format: "Nama Lengkap" atau "Nama Lengkap (Alias)" jika ada alias
     */
    public function getNamaDisplayAttribute(): string
    {
        $warga = $this->warga;
        if (!$warga) return '-';

        // Jika ada alias, tampilkan dengan nama lengkap
        if ($warga->nama_alias) {
            return "{$warga->nama_lengkap} ({$warga->nama_alias})";
        }

        // Jika tidak ada alias, hanya nama lengkap
        return $warga->nama_lengkap;
    }

    /**
     * Helper: Get nama lengkap untuk tampilan detail
     */
    public function getNamaLengkapAttribute(): string
    {
        $warga = $this->warga;
        if (!$warga) return '-';

        return $warga->nama_lengkap;
    }
}
