<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SettingUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Settings accessible by all authenticated users
    }

    public function rules(): array
    {
        return [
            'nama_rt' => 'nullable|string|max:100',
            'nama_rw' => 'nullable|string|max:100',
            'alamat_rt' => 'nullable|string|max:500',
            'kelurahan' => 'nullable|string|max:100',
            'kecamatan' => 'nullable|string|max:100',
            'kota' => 'nullable|string|max:100',
            'provinsi' => 'nullable|string|max:100',
            'kode_pos' => 'nullable|string|max:10',
            'nama_ketua_rt' => 'nullable|string|max:255',
            'no_hp_ketua' => 'nullable|string|max:20',
            'format_nomor_surat' => 'nullable|string|max:100',
            'format_nomor_surat_publik' => 'nullable|string|max:100',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'pwa_name' => 'nullable|string|max:100',
            'pwa_short_name' => 'nullable|string|max:50',
            'pwa_theme_color' => 'nullable|string|max:20',
            'pwa_background_color' => 'nullable|string|max:20',
        ];
    }

    public function messages(): array
    {
        return [
            'logo.image' => 'File logo harus berupa gambar.',
            'logo.max' => 'Ukuran logo maksimal 2MB.',
        ];
    }
}
