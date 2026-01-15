<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JenisBantuanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->canManageWarga();
    }

    public function rules(): array
    {
        $rules = [
            'nama' => 'required|string|max:100',
            'keterangan' => 'nullable|string|max:500',
        ];

        // For update, add unique check ignore
        if ($this->route('jenis_bantuan')) {
            $rules['nama'] = 'required|string|max:100|unique:jenis_bantuan,nama,' . $this->route('jenis_bantuan')->id;
        } else {
            $rules['nama'] = 'required|string|max:100|unique:jenis_bantuan,nama';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama jenis bantuan wajib diisi.',
            'nama.unique' => 'Nama jenis bantuan sudah ada.',
        ];
    }
}
