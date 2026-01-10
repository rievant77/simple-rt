<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiKegiatan extends Model
{
    protected $table = 'transaksi_kegiatan';

    protected $fillable = [
        'kas_kegiatan_id',
        'tanggal',
        'keterangan',
        'jenis',
        'nominal',
        'bukti',
        'user_id',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'nominal' => 'decimal:0',
    ];

    public function kasKegiatan(): BelongsTo
    {
        return $this->belongsTo(KasKegiatan::class, 'kas_kegiatan_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
