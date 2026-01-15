<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BantuanStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->canManageWarga();
    }

    public function rules(): array
    {
        return [
            'warga_id' => 'required|exists:warga,id',
            'jenis' => 'required|exists:jenis_bantuan,nama',
            'nominal' => 'nullable|numeric|min:0',
            'bulan_mulai' => 'required|integer|min:1|max:12',
            'tahun_mulai' => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'bulan_selesai' => 'nullable|integer|min:1|max:12',
            'tahun_selesai' => 'nullable|integer|min:2000|max:' . (date('Y') + 5),
            'status' => 'required|in:aktif,nonaktif',
            'catatan' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'warga_id.required' => 'Warga wajib dipilih.',
            'warga_id.exists' => 'Warga tidak valid.',
            'jenis.required' => 'Jenis bantuan wajib dipilih.',
            'jenis.exists' => 'Jenis bantuan tidak valid.',
            'bulan_mulai.required' => 'Bulan mulai wajib diisi.',
            'tahun_mulai.required' => 'Tahun mulai wajib diisi.',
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
