<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengeluaran extends Model
{
    protected $table = 'pengeluaran';

    protected $fillable = [
        'judul',
        'tanggal',
        'keterangan',
        'nominal',
        'kategori',
        'sumber_dana',
        'bukti_foto',
        'user_id',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'nominal' => 'decimal:0',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the source label for display
     */
    public function getSumberDanaLabelAttribute(): string
    {
        if (!$this->sumber_dana) {
            return 'Kas Umum';
        }

        if ($this->sumber_dana === 'denda_ronda') {
            return 'Denda Ronda';
        }

        if (str_starts_with($this->sumber_dana, 'iuran_')) {
            $jenisId = (int) str_replace('iuran_', '', $this->sumber_dana);
            $jenis = JenisIuran::find($jenisId);
            return $jenis ? $jenis->nama : 'Iuran';
        }

        return 'Kas Umum';
    }
}
