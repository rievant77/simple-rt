<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SensusStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->canManageWarga();
    }

    public function rules(): array
    {
        return [
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2020|max:2100',
            'total_kk' => 'required|integer|min:0',
            'total_jiwa' => 'required|integer|min:0',
            'lahir' => 'nullable|integer|min:0',
            'meninggal' => 'nullable|integer|min:0',
            'pindah' => 'nullable|integer|min:0',
            'datang' => 'nullable|integer|min:0',
            'catatan' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'bulan.required' => 'Bulan wajib dipilih.',
            'tahun.required' => 'Tahun wajib diisi.',
            'total_kk.required' => 'Total KK wajib diisi.',
            'total_jiwa.required' => 'Total jiwa wajib diisi.',
        ];
    }
}
