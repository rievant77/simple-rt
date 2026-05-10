<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Warga extends Model
{
    use HasFactory;
    protected $table = 'warga';

    protected $fillable = [
        'kartu_keluarga_id',
        'nik',
        'nama_depan',
        'nama_belakang',
        'nama',
        'nama_alias',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'no_hp',
        'alamat',
        'status_tinggal',
        'status_kawin',
        'agama',
        'is_kepala_keluarga',
        'hubungan_keluarga',
        'pekerjaan',
        'status_pekerjaan',
        'penghasilan',
        'status_rumah',
        'bukti_kepemilikan',
        'luas_tanah',
        'luas_bangunan',
        'kondisi_bangunan',
        'kendaraan',
        'jumlah_tanggungan',
        'is_disabilitas',
        'jenis_disabilitas',
        'is_janda_duda',
        'kondisi_khusus',
        'foto',
        'status_kependudukan',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'is_kepala_keluarga' => 'boolean',
        'is_disabilitas' => 'boolean',
        'is_janda_duda' => 'boolean',
    ];

    protected $appends = ['nama_lengkap'];

    /**
     * Boot method untuk otomatis set is_kepala_keluarga berdasarkan hubungan_keluarga
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-set is_kepala_keluarga saat creating
        static::creating(function ($warga) {
            $warga->is_kepala_keluarga = $warga->hubungan_keluarga === 'kepala';
        });

        // Auto-set is_kepala_keluarga saat updating
        static::updating(function ($warga) {
            if ($warga->isDirty('hubungan_keluarga')) {
                $warga->is_kepala_keluarga = $warga->hubungan_keluarga === 'kepala';
            }
        });
    }

    // Accessor untuk nama lengkap (gabungan nama depan + belakang)
    public function getNamaLengkapAttribute(): string
    {
        return trim($this->nama_depan . ' ' . ($this->nama_belakang ?? ''));
    }

    public function kartuKeluarga(): BelongsTo
    {
        return $this->belongsTo(KartuKeluarga::class, 'kartu_keluarga_id');
    }

    public function bantuan(): HasMany
    {
        return $this->hasMany(Bantuan::class, 'warga_id');
    }

    public function surat(): HasMany
    {
        return $this->hasMany(Surat::class, 'warga_id');
    }

    // Accessor untuk usia
    public function getUsiaAttribute(): int
    {
        return Carbon::parse($this->tanggal_lahir)->age;
    }

    // Helper: Cek apakah lansia (>60 tahun)
    public function isLansia(): bool
    {
        return $this->usia >= 60;
    }

    // Helper: Cek apakah balita (0-5 tahun)
    public function isBalita(): bool
    {
        return $this->usia <= 5;
    }

    // Helper: Cek apakah eligible untuk DPT
    public function isEligibleDpt(): bool
    {
        return ($this->usia >= 17 || $this->status_kawin !== 'belum_kawin')
            && $this->status_tinggal === 'tetap';
    }

    // Helper: Hitung skor kelayakan bantuan
    public function getSkorKelayakanAttribute(): int
    {
        $skor = 0;

        if (in_array($this->penghasilan, ['<500000', '500000-1000000'])) {
            $skor += 30;
        }
        if ($this->status_pekerjaan === 'tidak_tetap' || $this->status_pekerjaan === 'pengangguran') {
            $skor += 20;
        }
        if (in_array($this->status_rumah, ['sewa', 'menumpang'])) {
            $skor += 15;
        }
        if ($this->kendaraan === 'tidak_ada') {
            $skor += 10;
        }
        if ($this->jumlah_tanggungan > 3) {
            $skor += 15;
        }
        if ($this->is_disabilitas) {
            $skor += 10;
        }

        return $skor;
    }

    public function getStatusKelayakanAttribute(): string
    {
        $skor = $this->skor_kelayakan;
        if ($skor >= 60) return 'layak';
        if ($skor >= 40) return 'verifikasi';
        return 'tidak_layak';
    }
}
