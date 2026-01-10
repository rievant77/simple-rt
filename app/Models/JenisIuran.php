<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisIuran extends Model
{
    protected $table = 'jenis_iuran';

    protected $fillable = [
        'nama',
        'nominal',
        'periode',
        'deskripsi',
        'is_active',
    ];

    protected $casts = [
        'nominal' => 'decimal:0',
        'is_active' => 'boolean',
    ];

    public function iuran(): HasMany
    {
        return $this->hasMany(Iuran::class, 'jenis_iuran_id');
    }
}
