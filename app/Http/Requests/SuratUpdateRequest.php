<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SuratUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->canManageSurat();
    }

    public function rules(): array
    {
        return [
            'keperluan' => 'required|string|max:1000',
            'tanggal_surat' => 'nullable|date',
            'keterangan' => 'nullable|string|max:2000',
        ];
    }

    public function messages(): array
    {
        return [
            'keperluan.required' => 'Keperluan wajib diisi.',
        ];
    }
}
