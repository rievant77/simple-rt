<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class KelompokRentan extends Model
{
    protected $table = 'kelompok_rentan';

    protected $fillable = [
        'jenis',
        'warga_id',
        'nama',
        'jenis_kelamin',
        'tanggal_lahir',
        'nama_ibu',
        'nama_ayah',
        'alamat',
        'no_hp_keluarga',
        'tanggal_hpht',
        'perkiraan_lahir',
        'status_kehamilan',
        'jenis_disabilitas',
        'keterangan_disabilitas',
        'catatan',
        'tanggal_pendaftaran',
        'is_active',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_hpht' => 'date',
        'perkiraan_lahir' => 'date',
        'tanggal_pendaftaran' => 'date',
        'is_active' => 'boolean',
    ];

    public function warga(): BelongsTo
    {
        return $this->belongsTo(Warga::class);
    }

    // Accessor untuk nama (ambil dari warga jika ada)
    public function getNamaLengkapAttribute(): string
    {
        return $this->warga ? $this->warga->nama : ($this->nama ?? '-');
    }

    // Accessor untuk usia bayi dalam bulan
    public function getUsiaBalitaBulanAttribute(): ?int
    {
        if (!$this->tanggal_lahir && !$this->warga?->tanggal_lahir) {
            return null;
        }
        $tgl = $this->tanggal_lahir ?? $this->warga->tanggal_lahir;
        return Carbon::parse($tgl)->diffInMonths(now());
    }

    // Accessor untuk usia bayi dalam hari
    public function getUsiaBalitaHariAttribute(): ?int
    {
        if (!$this->tanggal_lahir && !$this->warga?->tanggal_lahir) {
            return null;
        }
        $tgl = $this->tanggal_lahir ?? $this->warga->tanggal_lahir;
        return Carbon::parse($tgl)->diffInDays(now());
    }

    // Accessor untuk usia kehamilan dalam minggu
    public function getUsiaKehamilanMingguAttribute(): ?int
    {
        if (!$this->tanggal_hpht) {
            return null;
        }
        return Carbon::parse($this->tanggal_hpht)->diffInWeeks(now());
    }

    // Accessor untuk label jenis
    public function getJenisLabelAttribute(): string
    {
        return match ($this->jenis) {
            'balita_baru_lahir' => 'Balita/Bayi Baru Lahir',
            'ibu_hamil' => 'Ibu Hamil',
            'disabilitas' => 'Disabilitas',
            default => $this->jenis,
        };
    }

    // Scope untuk filter per jenis
    public function scopeBalita($query)
    {
        return $query->where('jenis', 'balita_baru_lahir');
    }

    public function scopeIbuHamil($query)
    {
        return $query->where('jenis', 'ibu_hamil');
    }

    public function scopeDisabilitas($query)
    {
        return $query->where('jenis', 'disabilitas');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
