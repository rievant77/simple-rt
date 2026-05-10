<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KartuKeluarga extends Model
{
    use HasFactory;
    protected $table = 'kartu_keluarga';

    protected $fillable = [
        'no_kk',
        'alamat',
        'rt',
        'rw',
        'kelurahan',
        'kecamatan',
        'kota',
        'provinsi',
    ];

    public function anggota(): HasMany
    {
        return $this->hasMany(Warga::class, 'kartu_keluarga_id');
    }

    public function kepalaKeluarga()
    {
        return $this->hasOne(Warga::class, 'kartu_keluarga_id')
            ->where('is_kepala_keluarga', true);
    }

    public function iuran(): HasMany
    {
        return $this->hasMany(Iuran::class, 'kartu_keluarga_id');
    }
}
