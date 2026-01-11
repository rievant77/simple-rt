<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanSensus extends Model
{
    protected $table = 'laporan_sensus';

    protected $fillable = [
        'warga_id',
        'jenis', // sakit, meninggal, pindah_keluar, pindah_masuk, lainnya
        'tanggal',
        'keterangan',
        'bukti_foto',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function warga(): BelongsTo
    {
        return $this->belongsTo(Warga::class);
    }
}
