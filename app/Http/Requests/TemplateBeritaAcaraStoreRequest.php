<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TemplateBeritaAcaraStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama' => 'required|string|max:255|unique:template_berita_acara,nama',
            'deskripsi' => 'nullable|string|max:500',
            'konten' => 'required|string',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get custom attribute names for validator errors.
     */
    public function attributes(): array
    {
        return [
            'nama' => 'nama template',
            'deskripsi' => 'deskripsi',
            'konten' => 'konten template',
            'is_active' => 'status aktif',
        ];
    }

    /**
     * Get custom error messages.
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama template harus diisi.',
            'nama.unique' => 'Nama template sudah digunakan.',
            'nama.max' => 'Nama template maksimal 255 karakter.',
            'konten.required' => 'Konten template harus diisi.',
        ];
    }
}
