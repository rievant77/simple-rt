<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
        'status',
        'tanggal_bayar',
        'tanggal',
        'catatan',
    ];

    protected $casts = [
        'nominal' => 'decimal:0',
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

    public function isLunas(): bool
    {
        return $this->status === 'lunas';
    }
}
