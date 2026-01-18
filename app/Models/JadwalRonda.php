<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JadwalRonda extends Model
{
    protected $table = 'jadwal_ronda';

    protected $fillable = [
        'nama',
        'periode_mulai',
        'periode_selesai',
        'waktu_mulai',
        'waktu_selesai',
        'lokasi',
        'is_active',
        'keterangan',
        'created_by',
    ];

    protected $casts = [
        'periode_mulai' => 'date',
        'periode_selesai' => 'date',
        'is_active' => 'boolean',
    ];

    public function anggota(): HasMany
    {
        return $this->hasMany(AnggotaRonda::class, 'jadwal_ronda_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Helper: Get anggota by hari malam
    public function getAnggotaByHari(string $hari): \Illuminate\Database\Eloquent\Collection
    {
        return $this->anggota()
            ->where('hari_malam', $hari)
            ->orderBy('urutan')
            ->with('warga')
            ->get();
    }

    // Helper: Get all hari with anggota
    public function getJadwalPerHari(): array
    {
        $hariList = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'];
        $result = [];

        foreach ($hariList as $hari) {
            $result[$hari] = $this->getAnggotaByHari($hari);
        }

        return $result;
    }

    // Helper: Label hari malam
    public static function labelHariMalam(string $hari): string
    {
        return match ($hari) {
            'senin' => 'Malam Senin',
            'selasa' => 'Malam Selasa',
            'rabu' => 'Malam Rabu',
            'kamis' => 'Malam Kamis',
            'jumat' => "Malam Jum'at",
            'sabtu' => 'Malam Sabtu',
            'minggu' => 'Malam Minggu',
            default => ucfirst($hari),
        };
    }
}
