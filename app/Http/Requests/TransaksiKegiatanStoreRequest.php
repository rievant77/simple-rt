<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransaksiKegiatanStoreRequest extends FormRequest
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
            'kas_kegiatan_id' => 'required|exists:kas_kegiatan,id',
            'jenis' => 'required|in:pemasukan,pengeluaran',
            'keterangan' => 'required|string|max:500',
            'nominal' => 'required|numeric|min:0',
            'tanggal' => 'required|date',
        ];
    }

    /**
     * Get custom attribute names for validator errors.
     */
    public function attributes(): array
    {
        return [
            'kas_kegiatan_id' => 'kas kegiatan',
            'jenis' => 'jenis transaksi',
            'keterangan' => 'keterangan',
            'nominal' => 'nominal',
            'tanggal' => 'tanggal',
        ];
    }

    /**
     * Get custom error messages.
     */
    public function messages(): array
    {
        return [
            'kas_kegiatan_id.required' => 'Kas kegiatan harus dipilih.',
            'kas_kegiatan_id.exists' => 'Kas kegiatan tidak ditemukan.',
            'jenis.required' => 'Jenis transaksi harus dipilih.',
            'jenis.in' => 'Jenis transaksi harus pemasukan atau pengeluaran.',
            'keterangan.required' => 'Keterangan harus diisi.',
            'nominal.required' => 'Nominal harus diisi.',
            'nominal.numeric' => 'Nominal harus berupa angka.',
            'nominal.min' => 'Nominal tidak boleh negatif.',
            'tanggal.required' => 'Tanggal harus diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
        ];
    }
}
