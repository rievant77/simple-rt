<?php

namespace App\Imports;

use App\Models\Warga;
use App\Models\KartuKeluarga;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Carbon\Carbon;

class WargaImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure, SkipsOnError
{
    use SkipsFailures, SkipsErrors;

    /**
     * Normalize heading keys from Excel to expected format
     */
    protected function normalizeRow(array $row): array
    {
        // Map complex column names to simple field names (after slugify by Laravel Excel)
        $mapping = [
            'nik_16_digit' => 'nik',
            'nama_lengkap' => 'nama',
            'jenis_kelamin_lp' => 'jenis_kelamin',
            'tanggal_lahir_yyyy_mm_dd' => 'tanggal_lahir',
            'status_kawin_belum_kawinkawincerai_hidupcerai_mati' => 'status_kawin',
            'alamat_ktp' => 'alamat',
            'no_kk_16_digit' => 'no_kk',
            'status_tinggal_tetapkontrak' => 'status_tinggal',
            'status_pekerjaan_tetaptidak_tetappengangguranpelajar' => 'status_pekerjaan',
            'status_pekerjaan_tetaptidak_tetappengangguran' => 'status_pekerjaan',
            'penghasilan_500000500000_10000001000000_25000002500000' => 'penghasilan',
            'jumlah_tanggungan' => 'jumlah_tanggungan',
            'status_rumah_milik_sendirimilik_orang_tuasewadinas_menumpang' => 'status_rumah',
            'status_rumah_milik_sendirimilik_orang_tuasewadnasmenumpang' => 'status_rumah',
            'disabilitas_yatidak' => 'disabilitas',
            'jandaduda_yatidak' => 'janda_duda',
            'kondisi_khusus_sehathamilmenyusuisakit_kronis' => 'kondisi_khusus',
        ];

        $normalized = [];
        foreach ($row as $key => $value) {
            $normalizedKey = $mapping[$key] ?? $key;
            $normalized[$normalizedKey] = $value;
        }

        return $normalized;
    }

    public function model(array $row)
    {
        $row = $this->normalizeRow($row);

        // Skip if NIK already exists
        if (Warga::where('nik', $row['nik'])->exists()) {
            return null;
        }

        // Find or create KK
        $kk = null;
        if (!empty($row['no_kk'])) {
            $kk = KartuKeluarga::firstOrCreate(
                ['no_kk' => $row['no_kk']],
                ['alamat' => $row['alamat'] ?? '', 'rt' => '05', 'rw' => '02']
            );
        }

        // Convert gender
        $jk = 'L';
        if (stripos($row['jenis_kelamin'] ?? '', 'perempuan') !== false || ($row['jenis_kelamin'] ?? '') == 'P') {
            $jk = 'P';
        }

        // Convert status kawin (sesuai enum database: belum_kawin, kawin, cerai_hidup, cerai_mati)
        $statusKawin = 'belum_kawin';
        $sk = strtolower($row['status_kawin'] ?? '');
        if (strpos($sk, 'menikah') !== false || $sk === 'kawin') {
            $statusKawin = 'kawin';
        } elseif (strpos($sk, 'cerai') !== false && strpos($sk, 'hidup') !== false) {
            $statusKawin = 'cerai_hidup';
        } elseif (strpos($sk, 'cerai') !== false && strpos($sk, 'mati') !== false) {
            $statusKawin = 'cerai_mati';
        }

        // Split nama into nama_depan and nama_belakang
        $namaFull = $row['nama'] ?? '';
        $namaParts = explode(' ', $namaFull, 2);
        $namaDepan = $namaParts[0] ?? '';
        $namaBelakang = $namaParts[1] ?? '';

        // Validate status_pekerjaan (only valid values: tetap, tidak_tetap, pengangguran)
        $statusPekerjaan = strtolower($row['status_pekerjaan'] ?? '');
        $validStatusPekerjaan = ['tetap', 'tidak_tetap', 'pengangguran'];
        $statusPekerjaan = in_array($statusPekerjaan, $validStatusPekerjaan) ? $statusPekerjaan : null;

        // Validate penghasilan (only valid values)
        $penghasilan = $row['penghasilan'] ?? null;
        $validPenghasilan = ['<500000', '500000-1000000', '1000000-2500000', '>2500000'];
        $penghasilan = in_array($penghasilan, $validPenghasilan) ? $penghasilan : null;

        // Validate status_rumah (only valid values)
        $statusRumah = $row['status_rumah'] ?? $row['kepemilikan_rumah'] ?? null;
        $validStatusRumah = ['milik_sendiri', 'milik_orang_tua', 'sewa', 'dinas', 'menumpang'];
        $statusRumah = in_array($statusRumah, $validStatusRumah) ? $statusRumah : null;

        return new Warga([
            'nik' => $row['nik'],
            'nama' => $namaFull,
            'nama_depan' => $namaDepan,
            'nama_belakang' => $namaBelakang,
            'jenis_kelamin' => $jk,
            'tempat_lahir' => $row['tempat_lahir'] ?? '-',
            'tanggal_lahir' => Carbon::parse($row['tanggal_lahir'] ?? '2000-01-01'),
            'status_kawin' => $statusKawin,
            'alamat' => $row['alamat'] ?? '-',
            'no_hp' => $row['no_hp'] ?? null,
            'kartu_keluarga_id' => $kk?->id,
            'status_tinggal' => strtolower($row['status_tinggal'] ?? 'tetap') == 'kontrak' ? 'kontrak' : 'tetap',
            'pekerjaan' => $row['pekerjaan'] ?? 'Lainnya',
            'status_pekerjaan' => $statusPekerjaan,
            'penghasilan' => $penghasilan,
            'jumlah_tanggungan' => $row['jumlah_tanggungan'] ?? $row['tanggungan'] ?? 0,
            'status_rumah' => $statusRumah,
            'is_disabilitas' => strtolower($row['disabilitas'] ?? '') == 'ya',
            'is_janda_duda' => strtolower($row['janda_duda'] ?? '') == 'ya',
            'kondisi_khusus' => $row['kondisi_khusus'] ?? 'sehat',
        ]);
    }

    public function prepareForValidation(array $row): array
    {
        return $this->normalizeRow($row);
    }

    public function rules(): array
    {
        return [
            'nik' => 'required|string|size:16',
            'nama' => 'required|string|max:255',
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'nik.required' => 'Kolom NIK wajib diisi.',
            'nik.size' => 'NIK harus 16 digit.',
            'nama.required' => 'Kolom Nama wajib diisi.',
        ];
    }
}
