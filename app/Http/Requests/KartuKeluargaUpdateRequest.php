<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KartuKeluargaUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->canManageWarga();
    }

    public function rules(): array
    {
        $kkId = $this->route('kk')->id;

        return [
            'no_kk' => [
                'required',
                'string',
                'size:16',
                'regex:/^[0-9]+$/',
                Rule::unique('kartu_keluarga')->ignore($kkId),
            ],
            'alamat' => 'required|string|max:255',
            'rt' => 'required|string|max:3|regex:/^[0-9]+$/',
            'rw' => 'required|string|max:3|regex:/^[0-9]+$/',
            'kelurahan' => 'nullable|string|max:100',
            'kecamatan' => 'nullable|string|max:100',
            'kota' => 'nullable|string|max:100',
            'provinsi' => 'nullable|string|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'no_kk.required' => 'Nomor KK wajib diisi.',
            'no_kk.size' => 'Nomor KK harus 16 digit.',
            'no_kk.unique' => 'Nomor KK sudah terdaftar.',
            'no_kk.regex' => 'Nomor KK hanya boleh berisi angka.',
            'alamat.required' => 'Alamat wajib diisi.',
            'rt.required' => 'RT wajib diisi.',
            'rt.regex' => 'RT hanya boleh berisi angka.',
            'rw.required' => 'RW wajib diisi.',
            'rw.regex' => 'RW hanya boleh berisi angka.',
        ];
    }
}
