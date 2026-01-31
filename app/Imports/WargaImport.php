<?php

namespace App\Imports;

use App\Models\Warga;
use App\Models\KartuKeluarga;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class WargaImport implements ToModel, WithHeadingRow, SkipsOnError
{
    use SkipsErrors;

    /**
     * Get value from row with multiple possible key names
     */
    protected function getValue(array $row, array $possibleKeys, $default = null)
    {
        foreach ($possibleKeys as $key) {
            if (isset($row[$key]) && $row[$key] !== null && $row[$key] !== '') {
                return $row[$key];
            }
        }
        return $default;
    }

    /**
     * Parse date from various formats including Excel serial numbers
     */
    protected function parseDate($value, $default = '2000-01-01')
    {
        if (empty($value)) {
            return Carbon::parse($default);
        }

        // If it's already a Carbon/DateTime instance
        if ($value instanceof \DateTimeInterface) {
            return Carbon::instance($value);
        }

        // If it's a numeric value (Excel serial date)
        if (is_numeric($value)) {
            try {
                // Excel stores dates as number of days since 1899-12-30
                return Carbon::instance(Date::excelToDateTimeObject($value));
            } catch (\Exception $e) {
                Log::warning("Failed to parse Excel date: {$value}, error: " . $e->getMessage());
            }
        }

        // Try common date formats
        $formats = [
            'Y-m-d',
            'd/m/Y',
            'd-m-Y',
            'Y/m/d',
            'd/m/y',
            'd-m-y',
        ];

        foreach ($formats as $format) {
            try {
                $parsed = Carbon::createFromFormat($format, $value);
                if ($parsed !== false) {
                    return $parsed;
                }
            } catch (\Exception $e) {
                // Continue to next format
            }
        }

        // Last resort: try Carbon's flexible parsing
        try {
            return Carbon::parse($value);
        } catch (\Exception $e) {
            Log::warning("Failed to parse date: {$value}, using default: {$default}");
            return Carbon::parse($default);
        }
    }

    public function model(array $row)
    {
        // Log the row keys for debugging (can be removed later)
        Log::info('Warga Import Row Keys: ' . implode(', ', array_keys($row)));

        // Get NIK with multiple possible column names
        $nik = $this->getValue($row, [
            'nik',
            'nik_16_digit',
            0  // First column if numeric keys
        ]);

        // Get Nama with multiple possible column names
        $nama = $this->getValue($row, [
            'nama',
            'nama_lengkap',
            1  // Second column if numeric keys
        ]);

        // Skip if nik is empty
        if (empty($nik)) {
            Log::warning('Warga Import: NIK is empty, skipping row');
            return null;
        }

        // Skip if nama is empty
        if (empty($nama)) {
            Log::warning('Warga Import: Nama is empty, skipping row');
            return null;
        }

        // Check if warga already exists
        $existingWarga = Warga::where('nik', $nik)->first();

        // Get No KK (column J = index 9 in new template)
        $noKk = $this->getValue($row, [
            'no_kk',
            'no_kk_16_digit',
            'nokk',
            9  // 10th column if numeric keys
        ]);

        // Find or create KK
        $kk = null;
        if (!empty($noKk)) {
            $alamat = $this->getValue($row, ['alamat', 'alamat_ktp', 6], '');
            $kk = KartuKeluarga::firstOrCreate(
                ['no_kk' => $noKk],
                ['alamat' => $alamat, 'rt' => '05', 'rw' => '02']
            );
        }

        // Get jenis kelamin
        $jenisKelaminRaw = $this->getValue($row, [
            'jenis_kelamin',
            'jenis_kelamin_lp',
            2
        ], 'L');
        $jk = 'L';
        if (stripos($jenisKelaminRaw, 'perempuan') !== false || strtoupper($jenisKelaminRaw) == 'P') {
            $jk = 'P';
        }

        // Get tempat lahir
        $tempatLahir = $this->getValue($row, ['tempat_lahir', 3], '-');

        // Get tanggal lahir
        $tanggalLahirRaw = $this->getValue($row, [
            'tanggal_lahir',
            'tanggal_lahir_yyyy_mm_dd',
            4
        ], null);

        $tanggalLahir = $this->parseDate($tanggalLahirRaw);
        Log::info("Warga Import: Tanggal lahir raw: {$tanggalLahirRaw}, parsed: " . ($tanggalLahir ? $tanggalLahir->format('Y-m-d') : 'null'));

        // Get status kawin
        $statusKawinRaw = $this->getValue($row, [
            'status_kawin',
            'status_kawin_belum_kawinkawincerai_hidupcerai_mati',
            5
        ], 'belum_kawin');

        $statusKawin = 'belum_kawin';
        $sk = strtolower($statusKawinRaw);
        if (strpos($sk, 'menikah') !== false || $sk === 'kawin') {
            $statusKawin = 'kawin';
        } elseif (strpos($sk, 'cerai') !== false && strpos($sk, 'hidup') !== false) {
            $statusKawin = 'cerai_hidup';
        } elseif (strpos($sk, 'cerai') !== false && strpos($sk, 'mati') !== false) {
            $statusKawin = 'cerai_mati';
        }

        // Get agama
        $agamaRaw = $this->getValue($row, ['agama', 6], 'Islam');
        $validAgama = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
        $agama = in_array($agamaRaw, $validAgama) ? $agamaRaw : 'Islam';

        // Get alamat
        $alamat = $this->getValue($row, ['alamat', 'alamat_ktp', 7], '-');

        // Get no HP
        $noHp = $this->getValue($row, ['no_hp', 8]);

        // Get hubungan keluarga
        $hubunganKeluargaRaw = $this->getValue($row, [
            'hubungan_keluarga',
            10
        ], 'lainnya');
        $validHubungan = ['kepala', 'istri', 'anak', 'menantu', 'cucu', 'orang_tua', 'lainnya'];
        $hubunganKeluarga = in_array(strtolower($hubunganKeluargaRaw), $validHubungan)
            ? strtolower($hubunganKeluargaRaw)
            : 'lainnya';

        // Get status tinggal
        $statusTinggalRaw = $this->getValue($row, [
            'status_tinggal',
            'status_tinggal_tetapkontrak',
            11
        ], 'tetap');
        $statusTinggal = strtolower($statusTinggalRaw) == 'kontrak' ? 'kontrak' : 'tetap';

        // Get pekerjaan
        $pekerjaan = $this->getValue($row, ['pekerjaan', 12], 'Lainnya');

        // Get status pekerjaan (validate enum values)
        $statusPekerjaanRaw = $this->getValue($row, [
            'status_pekerjaan',
            'status_pekerjaan_tetaptidak_tetappengangguran',
            13
        ]);
        $validStatusPekerjaan = ['tetap', 'tidak_tetap', 'pengangguran'];
        $statusPekerjaan = in_array(strtolower($statusPekerjaanRaw ?? ''), $validStatusPekerjaan)
            ? strtolower($statusPekerjaanRaw)
            : null;

        // Get penghasilan (validate enum values)
        $penghasilanRaw = $this->getValue($row, [
            'penghasilan',
            'penghasilan_500000500000_10000001000000_25000002500000',
            14
        ]);
        $validPenghasilan = ['<500000', '500000-1000000', '1000000-2500000', '>2500000'];
        $penghasilan = in_array($penghasilanRaw, $validPenghasilan) ? $penghasilanRaw : null;

        // Get jumlah tanggungan
        $jumlahTanggungan = $this->getValue($row, ['jumlah_tanggungan', 'tanggungan', 15], 0);

        // Get status rumah (validate enum values)
        $statusRumahRaw = $this->getValue($row, [
            'status_rumah',
            'status_rumah_milik_sendirimilik_orang_tuasewadinas_menumpang',
            'kepemilikan_rumah',
            16
        ]);
        $validStatusRumah = ['milik_sendiri', 'milik_orang_tua', 'sewa', 'dinas', 'menumpang'];
        $statusRumah = in_array($statusRumahRaw, $validStatusRumah) ? $statusRumahRaw : null;

        // Get disabilitas
        $disabilitasRaw = $this->getValue($row, ['disabilitas', 'disabilitas_yatidak', 17], 'tidak');
        $isDisabilitas = strtolower($disabilitasRaw) == 'ya';

        // Get janda/duda
        $jandaDudaRaw = $this->getValue($row, ['janda_duda', 'jandaduda_yatidak', 18], 'tidak');
        $isJandaDuda = strtolower($jandaDudaRaw) == 'ya';

        // Get kondisi khusus
        $kondisiKhusus = $this->getValue($row, [
            'kondisi_khusus',
            'kondisi_khusus_sehathamilmenyusuisakit_kronis',
            19
        ], 'sehat');

        // Split nama into nama_depan and nama_belakang
        $namaParts = explode(' ', $nama, 2);
        $namaDepan = $namaParts[0] ?? '';
        $namaBelakang = $namaParts[1] ?? '';

        // Data to update/create
        $data = [
            'nama' => $nama,
            'nama_depan' => $namaDepan,
            'nama_belakang' => $namaBelakang,
            'jenis_kelamin' => $jk,
            'tempat_lahir' => $tempatLahir,
            'tanggal_lahir' => $tanggalLahir,
            'status_kawin' => $statusKawin,
            'agama' => $agama,
            'alamat' => $alamat,
            'no_hp' => $noHp,
            'kartu_keluarga_id' => $kk?->id,
            'hubungan_keluarga' => $hubunganKeluarga,
            'is_kepala_keluarga' => $hubunganKeluarga === 'kepala',
            'status_tinggal' => $statusTinggal,
            'pekerjaan' => $pekerjaan,
            'status_pekerjaan' => $statusPekerjaan,
            'penghasilan' => $penghasilan,
            'jumlah_tanggungan' => $jumlahTanggungan,
            'status_rumah' => $statusRumah,
            'is_disabilitas' => $isDisabilitas,
            'is_janda_duda' => $isJandaDuda,
            'kondisi_khusus' => $kondisiKhusus,
        ];

        // Update existing or create new
        if ($existingWarga) {
            Log::info("Warga Import: Updating existing warga NIK: {$nik}, Nama: {$nama}");
            $existingWarga->update($data);
            return null; // Return null karena sudah diupdate manual
        }

        Log::info("Warga Import: Creating new warga NIK: {$nik}, Nama: {$nama}");
        return new Warga(array_merge(['nik' => $nik], $data));
    }
}
