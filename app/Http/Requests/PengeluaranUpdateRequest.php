<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PengeluaranUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->canManageKeuangan();
    }

    public function rules(): array
    {
        return [
            'judul' => 'required|string|max:255',
            'keterangan' => 'nullable|string|max:1000',
            'kategori' => 'required|string|max:100',
            'sumber_dana' => 'required|string|max:50',
            'nominal' => 'required|numeric|min:0',
            'tanggal' => 'required|date',
            'bukti_foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required' => 'Judul pengeluaran wajib diisi.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'sumber_dana.required' => 'Sumber dana wajib dipilih.',
            'nominal.required' => 'Nominal wajib diisi.',
            'nominal.min' => 'Nominal tidak boleh negatif.',
            'tanggal.required' => 'Tanggal wajib diisi.',
            'bukti_foto.image' => 'File harus berupa gambar.',
            'bukti_foto.max' => 'Ukuran gambar maksimal 2MB.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->nominal) {
            $this->merge([
                'nominal' => $this->normalizeCurrency($this->nominal),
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
