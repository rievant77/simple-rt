<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Surat extends Model
{
    use HasFactory;
    protected $table = 'surat';

    protected $fillable = [
        'nomor_surat',
        'warga_id',
        'jenis',
        'tipe', // personal atau publik
        'subjek', // untuk surat publik
        'tempat_acara',
        'waktu_acara',
        'keperluan',
        'isi_surat',
        'kop_surat',
        'font_type',
        'nama_penandatangan',
        'jabatan_penandatangan',
        'penandatangan', // ketua, wakil, or keduanya
        'nama_rt',
        'nama_rw',
        'nama_kelurahan',
        'nama_kecamatan',
        'alamat_sekretariat',
        'tanggal_surat',
        'berlaku_sampai',
        'status',
        'approved_by',
        'approved_at',
        'file_pdf',
    ];

    protected $casts = [
        'tanggal_surat' => 'date',
        'berlaku_sampai' => 'date',
        'waktu_acara' => 'datetime',
        'approved_at' => 'datetime',
    ];

    public function warga(): BelongsTo
    {
        return $this->belongsTo(Warga::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Alias for approver - used in some views
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function getJenisLabelAttribute(): string
    {
        return match ($this->jenis) {
            'pengantar_domisili' => 'Surat Pengantar Domisili',
            'pengantar_ktp' => 'Surat Pengantar KTP',
            'keterangan_tidak_mampu' => 'Surat Keterangan Tidak Mampu',
            'pengantar_nikah' => 'Surat Pengantar Nikah',
            'skds' => 'Surat Keterangan Domisili Sementara',
            'undangan' => 'Surat Undangan',
            'pemberitahuan' => 'Surat Pemberitahuan',
            'lainnya' => 'Surat Lainnya',
            default => $this->jenis,
        };
    }

    public function isPending(): bool
    {
        return $this->status === 'menunggu_approval';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }
}
