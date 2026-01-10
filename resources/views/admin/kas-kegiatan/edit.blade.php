@extends('layouts.admin')

@section('title', 'Edit Kegiatan')
@section('header', 'Edit Data Kegiatan')
@section('subheader', 'Perbarui informasi kegiatan')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <a href="{{ route('kas-kegiatan.index') }}" class="hover:text-blue-600">Kas Kegiatan</a>
    <span class="mx-2">/</span>
    <a href="{{ route('kas-kegiatan.show', $kasKegiatan) }}" class="hover:text-blue-600">{{ $kasKegiatan->nama_kegiatan }}</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Edit</span>
@endsection

@section('content')
    <form action="{{ route('kas-kegiatan.update', $kasKegiatan) }}" method="POST" class="max-w-2xl">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
            <!-- Nama Kegiatan -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kegiatan <span class="text-red-500">*</span></label>
                <input type="text" name="nama_kegiatan" value="{{ old('nama_kegiatan', $kasKegiatan->nama_kegiatan) }}" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Periode -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', $kasKegiatan->tanggal_mulai->format('Y-m-d')) }}" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', $kasKegiatan->tanggal_selesai ? $kasKegiatan->tanggal_selesai->format('Y-m-d') : '') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status Kegiatan <span class="text-red-500">*</span></label>
                <select name="status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="aktif" {{ old('status', $kasKegiatan->status) == 'aktif' ? 'selected' : '' }}>Aktif (Sedang Berjalan)</option>
                    <option value="selesai" {{ old('status', $kasKegiatan->status) == 'selesai' ? 'selected' : '' }}>Selesai (Ditutup)</option>
                    <option value="dibatalkan" {{ old('status', $kasKegiatan->status) == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="3"
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('deskripsi', $kasKegiatan->deskripsi) }}</textarea>
            </div>
        </div>

        <div class="flex items-center justify-end space-x-3 mt-6">
            <a href="{{ route('kas-kegiatan.show', $kasKegiatan) }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-save mr-2"></i>
                Simpan Perubahan
            </button>
        </div>
    </form>
@endsection
