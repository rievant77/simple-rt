@extends('layouts.admin')

@section('title', 'Catat Peristiwa Sensus')
@section('header', 'Catat Peristiwa')
@section('subheader', 'Laporkan perubahan data warga (sakit, meninggal, pindah)')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <a href="{{ route('sensus.index') }}" class="hover:text-blue-600">Data Sensus</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Baru</span>
@endsection

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('sensus.store') }}" method="POST" enctype="multipart/form-data" x-data="{ jenis: '' }">
            @csrf

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6">
                <!-- Warga Select -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Warga <span class="text-red-500">*</span></label>
                    <div class="text-xs text-gray-500 mb-2">Hanya menampilkan warga dengan status 'Menetap'</div>
                    <select name="warga_id" required class="select2 w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih Nama / NIK --</option>
                        @foreach($warga as $w)
                            <option value="{{ $w->id }}">{{ $w->nama }} - {{ $w->nik }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Jenis Laporan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Peristiwa <span class="text-red-500">*</span></label>
                    <select name="jenis" x-model="jenis" required class="select2 w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih Jenis --</option>
                        <option value="sakit">Sakit</option>
                        <option value="meninggal">Meninggal Dunia</option>
                        <option value="pindah_keluar">Pindah Keluar (Domisili)</option>
                        <option value="lainnya">Lainnya</option>
                    </select>

                    <div x-show="jenis === 'meninggal'" class="mt-2 p-3 bg-red-50 text-red-800 text-sm rounded-lg flex items-start">
                        <i class="fas fa-exclamation-triangle mt-0.5 mr-2"></i>
                        <span>Perhatian: Memilih opsi ini akan otomatis mengubah status warga menjadi <strong>Meninggal</strong> dan menonaktifkan data warga tersebut.</span>
                    </div>

                    <div x-show="jenis === 'pindah_keluar'" class="mt-2 p-3 bg-yellow-50 text-yellow-800 text-sm rounded-lg flex items-start">
                        <i class="fas fa-info-circle mt-0.5 mr-2"></i>
                        <span>Perhatian: Memilih opsi ini akan mengubah status warga menjadi <strong>Pindah</strong>.</span>
                    </div>
                </div>

                <!-- Tanggal -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Peristiwa <span class="text-red-500">*</span></label>
                    <input type="text" name="tanggal" value="{{ date('Y-m-d') }}" required
                           class="datepicker w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Pilih tanggal">
                </div>

                <!-- Keterangan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan Detail</label>
                    <textarea name="keterangan" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                              placeholder="Jelaskan detail peristiwa (diagnosa sakit, alamat pindah, atau sebab meninggal)..."></textarea>
                </div>

                <!-- Bukti Foto -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bukti Foto / Surat (Opsional)</label>
                    <input type="file" name="bukti_foto" accept="image/*"
                           class="w-full text-sm text-gray-500
                                  file:mr-4 file:py-2 file:px-4
                                  file:rounded-full file:border-0
                                  file:text-sm file:font-semibold
                                  file:bg-blue-50 file:text-blue-700
                                  hover:file:bg-blue-100">
                    <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG. Max: 2MB</p>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end space-x-3 mt-6">
                <a href="{{ route('sensus.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-save mr-2"></i>
                    Simpan Laporan
                </button>
            </div>
        </form>
    </div>
@endsection
