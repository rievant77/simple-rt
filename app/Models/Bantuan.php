<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bantuan extends Model
{
    protected $table = 'bantuan';

    protected $fillable = [
        'warga_id',
        'jenis',
        'jenis_lainnya',
        'nominal',
        'bulan_mulai',
        'tahun_mulai',
        'bulan_selesai',
        'tahun_selesai',
        'status',
        'catatan',
    ];

    protected $casts = [
        'nominal' => 'decimal:0',
    ];

    public function warga(): BelongsTo
    {
        return $this->belongsTo(Warga::class);
    }

    public function getJenisLabelAttribute(): string
    {
        return match ($this->jenis) {
            'blt' => 'BLT',
            'bansos' => 'Bansos',
            'pkh' => 'PKH',
            'bpnt' => 'BPNT',
            'kip' => 'KIP',
            'kis' => 'KIS',
            'lainnya' => $this->jenis_lainnya ?? 'Lainnya',
            default => $this->jenis,
        };
    }

    public function isAktif(): bool
    {
        return $this->status === 'aktif';
    }
}
