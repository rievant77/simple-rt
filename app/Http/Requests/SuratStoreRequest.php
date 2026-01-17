<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SuratStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->canManageSurat();
    }

    public function rules(): array
    {
        return [
            'tipe' => 'required|in:personal,publik',
            'warga_id' => 'required_if:tipe,personal|nullable|exists:warga,id',
            'jenis' => 'required|string|max:100',
            'keperluan' => 'required|string|max:1000',
            'subjek' => 'required_if:tipe,publik|nullable|string|max:255',
            'tempat_acara' => 'nullable|string|max:255',
            'waktu_acara' => 'nullable|date',
            'keterangan' => 'nullable|string|max:2000',
            'tanggal_surat' => 'nullable|date',
            'penandatangan' => 'required|in:ketua,wakil,keduanya',
        ];
    }

    public function messages(): array
    {
        return [
            'tipe.required' => 'Tipe surat wajib dipilih.',
            'warga_id.required_if' => 'Warga wajib dipilih untuk surat personal.',
            'warga_id.exists' => 'Warga tidak valid.',
            'jenis.required' => 'Jenis surat wajib diisi.',
            'keperluan.required' => 'Keperluan wajib diisi.',
            'subjek.required_if' => 'Subjek wajib diisi untuk surat publik.',
        ];
    }
}
