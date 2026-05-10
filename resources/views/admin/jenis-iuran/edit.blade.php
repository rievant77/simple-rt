@extends('layouts.admin')

@section('title', 'Edit Jenis Iuran')
@section('header', 'Edit Jenis Iuran')
@section('subheader', 'Ubah informasi jenis iuran')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <form action="{{ route('jenis-iuran.update', $jenisIuran) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Iuran <span class="text-red-500">*</span></label>
                        <input type="text" name="nama" value="{{ old('nama', $jenisIuran->nama) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nominal (Rp) <span class="text-red-500">*</span></label>
                    <input type="text" name="nominal" value="{{ old('nominal', $jenisIuran->nominal) }}" required inputmode="numeric" class="currency-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>


                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Periode Pembayaran <span class="text-red-500">*</span></label>
                        <select name="periode" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="bulan" {{ old('periode', $jenisIuran->periode) == 'bulan' ? 'selected' : '' }}>Bulanan</option>
                            <option value="minggu" {{ old('periode', $jenisIuran->periode) == 'minggu' ? 'selected' : '' }}>Mingguan</option>
                            <option value="hari" {{ old('periode', $jenisIuran->periode) == 'hari' ? 'selected' : '' }}>Harian</option>
                        </select>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $jenisIuran->is_active) ? 'checked' : '' }} class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="is_active" class="ml-2 block text-sm text-gray-900">Aktifkan Iuran ini</label>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                        <textarea name="deskripsi" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('deskripsi', $jenisIuran->deskripsi) }}</textarea>
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <a href="{{ route('jenis-iuran.index') }}" class="px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">Batal</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
