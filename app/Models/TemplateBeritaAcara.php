<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class TemplateBeritaAcara extends Model
{
    protected $table = 'template_berita_acara';

    protected $fillable = [
        'nama_template',
        'kategori',
        'konten_template',
        'deskripsi',
        'placeholder_info',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'placeholder_info' => 'array',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Helper Methods
    public function getKategoriLabelAttribute(): string
    {
        return match ($this->kategori) {
            'rapat_rt' => 'Rapat RT',
            'rapat_rw' => 'Rapat RW',
            'kegiatan_sosial' => 'Kegiatan Sosial',
            'pemeriksaan' => 'Pemeriksaan/Audit',
            'musyawarah' => 'Musyawarah',
            'lainnya' => 'Lainnya',
            default => ucwords(str_replace('_', ' ', $this->kategori)),
        };
    }

    /**
     * Replace placeholders in template with actual data
     */
    public function replacePlaceholders(array $data = []): string
    {
        $content = $this->konten_template;

        // Auto placeholders from current datetime
        $content = str_replace('{tanggal}', Carbon::now()->translatedFormat('d F Y'), $content);
        $content = str_replace('{waktu}', Carbon::now()->format('H:i'), $content);
        $content = str_replace('{hari}', Carbon::now()->translatedFormat('l'), $content);

        // Settings placeholders - get directly from Setting model
        try {
            $settings = \App\Models\Setting::getGroup('general');
        } catch (\Exception $e) {
            $settings = [];
        }
        $content = str_replace('{nama_rt}', $settings['nama_rt'] ?? '', $content);
        $content = str_replace('{nama_rw}', $settings['nama_rw'] ?? '', $content);
        $content = str_replace('{nama_kelurahan}', $settings['nama_kelurahan'] ?? '', $content);
        $content = str_replace('{nama_kecamatan}', $settings['nama_kecamatan'] ?? '', $content);
        $content = str_replace('{alamat_sekretariat}', $settings['alamat_sekretariat'] ?? '', $content);

        // Manual data from user input
        foreach ($data as $key => $value) {
            $content = str_replace('{' . $key . '}', $value, $content);
        }

        return $content;
    }

    /**
     * Get list of available placeholders
     */
    public static function getAvailablePlaceholders(): array
    {
        return [
            'Auto-filled' => [
                '{tanggal}' => 'Tanggal hari ini (contoh: 13 Januari 2026)',
                '{waktu}' => 'Waktu saat ini (contoh: 10:00)',
                '{hari}' => 'Nama hari (contoh: Senin)',
            ],
            'Data RT/RW' => [
                '{nama_rt}' => 'Nama RT dari pengaturan',
                '{nama_rw}' => 'Nama RW dari pengaturan',
                '{nama_kelurahan}' => 'Nama kelurahan',
                '{nama_kecamatan}' => 'Nama kecamatan',
                '{alamat_sekretariat}' => 'Alamat sekretariat',
            ],
            'Custom (Isi Manual)' => [
                '{tempat}' => 'Tempat acara/rapat',
                '{agenda}' => 'Agenda rapat',
                '{peserta}' => 'Daftar peserta',
                '{pembahasan}' => 'Isi pembahasan',
                '{keputusan}' => 'Keputusan rapat',
                '{acara}' => 'Nama acara',
            ],
        ];
    }
}
