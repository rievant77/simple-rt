<?php

namespace App\Http\Requests;

use App\Models\Warga;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WargaUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->canManageWarga();
    }

    public function rules(): array
    {
        $wargaId = $this->route('warga')->id;

        return [
            'kartu_keluarga_id' => 'required|exists:kartu_keluarga,id',
            'nik' => [
                'required',
                'string',
                'size:16',
                'regex:/^[0-9]+$/',
                Rule::unique('warga')->ignore($wargaId),
            ],
            'nama_depan' => 'required|string|max:100',
            'nama_belakang' => 'nullable|string|max:100',
            'nama_alias' => 'nullable|string|max:100',
            'nama' => 'required|string|max:200',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date|before_or_equal:today',
            'no_hp' => 'nullable|string|max:15|regex:/^[0-9]+$/',
            'alamat' => 'nullable|string|max:500',
            'status_tinggal' => 'required|in:tetap,kontrak',
            'status_kawin' => 'required|in:belum_kawin,kawin,cerai_hidup,cerai_mati',
            'agama' => 'required|in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu',
            'is_kepala_keluarga' => 'boolean',
            'hubungan_keluarga' => 'required|in:kepala,istri,anak,menantu,cucu,orang_tua,lainnya',
            'pekerjaan' => 'nullable|string|max:255',
            'status_pekerjaan' => 'nullable|in:tetap,tidak_tetap,pengangguran,pelajar,pensiunan',
            'penghasilan' => 'nullable|in:<500000,500000-1000000,1000000-2500000,>2500000',
            'status_rumah' => 'nullable|in:milik_sendiri,milik_orang_tua,sewa,dinas,menumpang',
            'kendaraan' => 'nullable|in:tidak_ada,motor,mobil,motor_mobil',
            'jumlah_tanggungan' => 'nullable|integer|min:0|max:20',
            'is_disabilitas' => 'boolean',
            'is_janda_duda' => 'boolean',
            'kondisi_khusus' => 'nullable|in:sehat,hamil,menyusui,sakit_kronis',
            'foto' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'nik.required' => 'NIK wajib diisi.',
            'nik.size' => 'NIK harus 16 digit.',
            'nik.unique' => 'NIK sudah terdaftar.',
            'nik.regex' => 'NIK hanya boleh berisi angka.',
            'nama_depan.required' => 'Nama depan wajib diisi.',
            'nama_depan.max' => 'Nama depan maksimal 100 karakter.',
            'nama_belakang.max' => 'Nama belakang maksimal 100 karakter.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh lebih dari hari ini.',
            'no_hp.regex' => 'Nomor HP hanya boleh berisi angka.',
            'kartu_keluarga_id.required' => 'Kartu Keluarga wajib dipilih.',
            'kartu_keluarga_id.exists' => 'Kartu Keluarga tidak valid.',
            'hubungan_keluarga.unique_kepala' => 'KK ini sudah memiliki Kepala Keluarga.',
        ];
    }

    /**
     * Validasi tambahan: cek duplikat kepala keluarga dalam satu KK
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->hubungan_keluarga === 'kepala' && $this->kartu_keluarga_id) {
                $wargaId = $this->route('warga')->id;

                $existingKepala = Warga::where('kartu_keluarga_id', $this->kartu_keluarga_id)
                    ->where('hubungan_keluarga', 'kepala')
                    ->where('id', '!=', $wargaId)
                    ->exists();

                if ($existingKepala) {
                    $validator->errors()->add('hubungan_keluarga', 'KK ini sudah memiliki Kepala Keluarga.');
                }
            }
        });
    }

    protected function prepareForValidation(): void
    {
        // Convert text fields to title case (capitalize first letter of each word)
        $namaDepan = $this->nama_depan ? ucwords(strtolower($this->nama_depan)) : null;
        $namaBelakang = $this->nama_belakang ? ucwords(strtolower($this->nama_belakang)) : null;

        $this->merge([
            'is_kepala_keluarga' => $this->boolean('is_kepala_keluarga'),
            'is_disabilitas' => $this->boolean('is_disabilitas'),
            'is_janda_duda' => $this->boolean('is_janda_duda'),
            // Title case for text fields
            'nama_depan' => $namaDepan,
            'nama_belakang' => $namaBelakang,
            'nama_alias' => $this->nama_alias ? ucwords(strtolower($this->nama_alias)) : null,
            'tempat_lahir' => $this->tempat_lahir ? ucwords(strtolower($this->tempat_lahir)) : null,
            'pekerjaan' => $this->pekerjaan ? ucwords(strtolower($this->pekerjaan)) : null,
            'alamat' => $this->alamat ? ucwords(strtolower($this->alamat)) : null,
            // Generate nama from nama_depan + nama_belakang for backward compatibility
            'nama' => trim(($namaDepan ?? '') . ' ' . ($namaBelakang ?? '')),
        ]);
    }
}
