<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IuranStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->canManageKeuangan();
    }

    public function rules(): array
    {
        return [
            'kartu_keluarga_id' => 'required|exists:kartu_keluarga,id',
            'jenis_iuran_id' => 'required|exists:jenis_iuran,id',
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2020|max:2100',
            'minggu' => 'nullable|integer|min:0|max:5',
            'nominal' => 'required|numeric|min:0',
            'status' => 'required|in:lunas,belum_bayar',
            'tanggal_bayar' => 'nullable|date',
            'tanggal' => 'nullable|date',
            'catatan' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'kartu_keluarga_id.required' => 'Kartu Keluarga wajib dipilih.',
            'kartu_keluarga_id.exists' => 'Kartu Keluarga tidak valid.',
            'jenis_iuran_id.required' => 'Jenis iuran wajib dipilih.',
            'jenis_iuran_id.exists' => 'Jenis iuran tidak valid.',
            'nominal.required' => 'Nominal wajib diisi.',
            'nominal.min' => 'Nominal tidak boleh negatif.',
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
