@extends('layouts.admin')

@section('title', 'Tambah KK')
@section('header', 'Tambah Kartu Keluarga Baru')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <a href="{{ route('kk.index') }}" class="hover:text-blue-600">Data KK</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Tambah</span>
@endsection

@section('content')
    <form action="{{ route('kk.store') }}" method="POST" class="max-w-3xl">
        @csrf

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-id-card text-blue-500 mr-2"></i>
                Data Kartu Keluarga
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">No. Kartu Keluarga <span class="text-red-500">*</span></label>
                        <input type="text" name="no_kk" value="{{ old('no_kk') }}" required maxlength="16"
                               class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 {{ $errors->has('no_kk') ? 'border-red-500' : 'border-gray-300' }}">
                           placeholder="16 digit No. KK">
                    @error('no_kk')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat <span class="text-red-500">*</span></label>
                    <textarea name="alamat" rows="2" required
                              class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 {{ $errors->has('alamat') ? 'border-red-500' : 'border-gray-300' }}"
                              placeholder="Alamat lengkap">{{ old('alamat', 'Kampung Gasol') }}</textarea>
                    @error('alamat')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">RT <span class="text-red-500">*</span></label>
                    <input type="text" name="rt" value="{{ old('rt', '003') }}" maxlength="3" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">RW <span class="text-red-500">*</span></label>
                    <input type="text" name="rw" value="{{ old('rw', '003') }}" maxlength="3" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kelurahan/Desa</label>
                    <input type="text" name="kelurahan" value="Gasol" readonly
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-500 cursor-not-allowed">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kecamatan</label>
                    <input type="text" name="kecamatan" value="Cugenang" readonly
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-500 cursor-not-allowed">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kota/Kabupaten</label>
                    <input type="text" name="kota" value="Cianjur" readonly
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-500 cursor-not-allowed">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Provinsi</label>
                    <input type="text" name="provinsi" value="Jawa Barat" readonly
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-500 cursor-not-allowed">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end space-x-3 mt-6">
            <a href="{{ route('kk.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-save mr-2"></i>
                Simpan
            </button>
        </div>
    </form>
@endsection
