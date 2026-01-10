<?php

namespace App\Imports;

use App\Models\Warga;
use App\Models\KartuKeluarga;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Carbon\Carbon;

class WargaImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        // Find or create KK
        $kk = null;
        if (!empty($row['no_kk'])) {
            $kk = KartuKeluarga::firstOrCreate(
                ['no_kk' => $row['no_kk']],
                ['alamat' => $row['alamat_ktp'] ?? '', 'rt' => '05', 'rw' => '02']
            );
        }

        // Convert gender
        $jk = 'L';
        if (stripos($row['jenis_kelamin'] ?? '', 'perempuan') !== false || ($row['jenis_kelamin'] ?? '') == 'P') {
            $jk = 'P';
        }

        // Convert status kawin
        $statusKawin = 'belum_menikah';
        $sk = strtolower($row['status_kawin'] ?? '');
        if (strpos($sk, 'menikah') !== false || strpos($sk, 'kawin') !== false) {
            $statusKawin = 'menikah';
        } elseif (strpos($sk, 'janda') !== false) {
            $statusKawin = 'janda';
        } elseif (strpos($sk, 'duda') !== false) {
            $statusKawin = 'duda';
        }

        return new Warga([
            'nik' => $row['nik'],
            'nama' => $row['nama'],
            'jenis_kelamin' => $jk,
            'tempat_lahir' => $row['tempat_lahir'] ?? '-',
            'tanggal_lahir' => Carbon::parse($row['tanggal_lahir'] ?? '2000-01-01'),
            'status_kawin' => $statusKawin,
            'alamat_ktp' => $row['alamat_ktp'] ?? '-',
            'no_hp' => $row['no_hp'] ?? null,
            'kartu_keluarga_id' => $kk?->id,
            'status_tinggal' => strtolower($row['status_tinggal'] ?? 'tetap') == 'kontrak' ? 'kontrak' : 'tetap',
            'pekerjaan' => $row['pekerjaan'] ?? 'Lainnya',
            'status_pekerjaan' => $row['status_pekerjaan'] ?? null,
            'penghasilan' => $row['penghasilan'] ?? null,
            'tanggungan' => $row['tanggungan'] ?? 0,
            'kepemilikan_rumah' => $row['kepemilikan_rumah'] ?? null,
            'is_disabilitas' => strtolower($row['disabilitas'] ?? '') == 'ya',
            'is_janda_duda' => strtolower($row['janda_duda'] ?? '') == 'ya',
            'kondisi_khusus' => $row['kondisi_khusus'] ?? 'sehat',
        ]);
    }

    public function rules(): array
    {
        return [
            'nik' => 'required|string|size:16|unique:warga,nik',
            'nama' => 'required|string|max:255',
        ];
    }
}
