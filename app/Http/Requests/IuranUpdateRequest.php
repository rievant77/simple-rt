<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IuranUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->canManageKeuangan();
    }

    public function rules(): array
    {
        return [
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
            'nominal.required' => 'Nominal wajib diisi.',
            'nominal.min' => 'Nominal tidak boleh negatif.',
            'status.required' => 'Status wajib dipilih.',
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
