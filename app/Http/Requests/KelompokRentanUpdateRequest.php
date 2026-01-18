<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KelompokRentanUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'warga_id' => 'required|exists:warga,id',
            'kategori' => 'required|in:lansia,disabilitas,yatim_piatu,janda_duda,sakit_menahun,balita,ibu_hamil',
            'keterangan' => 'nullable|string|max:500',
            'status' => 'required|in:aktif,tidak_aktif',
        ];
    }

    /**
     * Get custom attribute names for validator errors.
     */
    public function attributes(): array
    {
        return [
            'warga_id' => 'warga',
            'kategori' => 'kategori',
            'keterangan' => 'keterangan',
            'status' => 'status',
        ];
    }

    /**
     * Get custom error messages.
     */
    public function messages(): array
    {
        return [
            'warga_id.required' => 'Warga harus dipilih.',
            'warga_id.exists' => 'Warga tidak ditemukan.',
            'kategori.required' => 'Kategori harus dipilih.',
            'kategori.in' => 'Kategori tidak valid.',
            'status.required' => 'Status harus dipilih.',
            'status.in' => 'Status tidak valid.',
        ];
    }
}
