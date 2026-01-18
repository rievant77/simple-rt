<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JadwalRondaStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->canManageWarga();
    }

    public function rules(): array
    {
        return [
            'nama' => 'required|string|max:255',
            'periode_mulai' => 'required|date',
            'periode_selesai' => 'nullable|date|after_or_equal:periode_mulai',
            'waktu_mulai' => 'nullable|date_format:H:i',
            'waktu_selesai' => 'nullable|date_format:H:i',
            'lokasi' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
            // Anggota per hari
            'anggota' => 'nullable|array',
            'anggota.*' => 'nullable|array',
            'anggota.*.*' => 'nullable|exists:warga,id',
            'piket' => 'nullable|array',
            'piket.*' => 'nullable|array',
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama jadwal wajib diisi.',
            'periode_mulai.required' => 'Periode mulai wajib diisi.',
            'periode_selesai.after_or_equal' => 'Periode selesai harus setelah atau sama dengan periode mulai.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}
