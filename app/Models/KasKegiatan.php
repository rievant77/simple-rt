<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KasKegiatan extends Model
{
    protected $table = 'kas_kegiatan';

    protected $fillable = [
        'nama',
        'deskripsi',
        'tanggal_mulai',
        'tanggal_selesai',
        'saldo_awal',
        'status',
        'user_id',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'saldo_awal' => 'decimal:0',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(TransaksiKegiatan::class, 'kas_kegiatan_id');
    }

    public function getSaldoAttribute(): float
    {
        $masuk = $this->transaksi()->where('jenis', 'masuk')->sum('nominal');
        $keluar = $this->transaksi()->where('jenis', 'keluar')->sum('nominal');
        return $this->saldo_awal + $masuk - $keluar;
    }

    public function isAktif(): bool
    {
        return $this->status === 'aktif';
    }
}
