<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IuranPembayaran extends Model
{
    protected $table = 'iuran_pembayaran';

    protected $fillable = [
        'iuran_id',
        'iuran_referensi_id',
        'jumlah',
        'tanggal_bayar',
        'catatan',
        'dibuat_oleh',
    ];

    protected $casts = [
        'jumlah' => 'decimal:0',
        'tanggal_bayar' => 'date',
    ];

    public function iuran(): BelongsTo
    {
        return $this->belongsTo(Iuran::class, 'iuran_id');
    }

    public function iuranReferensi(): BelongsTo
    {
        return $this->belongsTo(Iuran::class, 'iuran_referensi_id');
    }
}
