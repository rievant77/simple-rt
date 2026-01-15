<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JenisIuranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->canManageKeuangan();
    }

    public function rules(): array
    {
        $rules = [
            'nama' => 'required|string|max:100',
            'nominal_default' => 'nullable|numeric|min:0',
            'periode' => 'required|in:bulanan,mingguan,tahunan,sekali',
            'is_active' => 'boolean',
            'keterangan' => 'nullable|string|max:500',
        ];

        // For update, add unique check ignore
        if ($this->route('jenis_iuran')) {
            $rules['nama'] = 'required|string|max:100|unique:jenis_iuran,nama,' . $this->route('jenis_iuran')->id;
        } else {
            $rules['nama'] = 'required|string|max:100|unique:jenis_iuran,nama';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama jenis iuran wajib diisi.',
            'nama.unique' => 'Nama jenis iuran sudah ada.',
            'periode.required' => 'Periode wajib dipilih.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
        ]);

        if ($this->nominal_default) {
            $this->merge([
                'nominal_default' => $this->normalizeCurrency($this->nominal_default),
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
