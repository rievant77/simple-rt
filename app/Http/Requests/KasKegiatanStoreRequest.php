<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KasKegiatanStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->canManageKeuangan();
    }

    public function rules(): array
    {
        return [
            'nama_kegiatan' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'anggaran' => 'nullable|numeric|min:0',
            'keterangan' => 'nullable|string|max:1000',
            'status' => 'required|in:aktif,selesai',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_kegiatan.required' => 'Nama kegiatan wajib diisi.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus setelah atau sama dengan tanggal mulai.',
            'anggaran.min' => 'Anggaran tidak boleh negatif.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->anggaran) {
            $this->merge([
                'anggaran' => $this->normalizeCurrency($this->anggaran),
            ]);
        }
    }

    private function normalizeCurrency($value): float
    {
        if (is_numeric($value)) {
            return (float) $value;
        }
        $cleaned = preg_replace('/[^\d]/', '', $value);
        return (float) $cleaned;
    }
}
