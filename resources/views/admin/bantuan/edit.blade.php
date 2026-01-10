@extends('layouts.admin')

@section('title', 'Edit Bantuan')
@section('header', 'Edit Data Bantuan')
@section('subheader', 'Perbarui data penerimaan bantuan')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <a href="{{ route('bantuan.index') }}" class="hover:text-blue-600">Bantuan</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Edit</span>
@endsection

@section('content')
    <form action="{{ route('bantuan.update', $bantuan) }}" method="POST" class="max-w-3xl">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6">
            <!-- Penerima Readonly -->
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                <p class="text-sm font-medium text-gray-500">Penerima Bantuan</p>
                <p class="text-lg font-bold text-gray-900">{{ $bantuan->warga->nama }}</p>
                <p class="text-sm text-gray-600">NIK: {{ $bantuan->warga->nik }}</p>
                <p class="text-sm text-gray-600 mt-1">
                    Skor Kelayakan: <span class="font-medium">{{ $bantuan->warga->skor_kelayakan }}</span>
                    ({{ ucfirst(str_replace('_', ' ', $bantuan->warga->status_kelayakan)) }})
                </p>
            </div>

            <!-- Detail Bantuan -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Bantuan <span class="text-red-500">*</span></label>
                    <select name="jenis" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih Jenis --</option>
                        @foreach($jenisBantuan as $jb)
                            <option value="{{ $jb->nama }}" {{ old('jenis', $bantuan->jenis) == $jb->nama ? 'selected' : '' }}>
                                {{ $jb->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nominal (Opsional)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">Rp</span>
                        <input type="number" name="nominal" value="{{ old('nominal', $bantuan->nominal) }}" min="0"
                               class="w-full pl-10 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Keaktifan <span class="text-red-500">*</span></label>
                    <select name="status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="aktif" {{ old('status', $bantuan->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status', $bantuan->status) == 'nonaktif' ? 'selected' : '' }}>Non-Aktif</option>
                    </select>
                </div>
            </div>

            <!-- Periode Mulai -->
            <div class="border-t border-gray-100 pt-4">
                <h4 class="text-sm font-semibold text-gray-900 mb-3">Mulai Periode</h4>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Bulan <span class="text-red-500">*</span></label>
                        <select name="bulan_mulai" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            @foreach(range(1, 12) as $m)
                                <option value="{{ $m }}" {{ old('bulan_mulai', $bantuan->bulan_mulai) == $m ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tahun <span class="text-red-500">*</span></label>
                        <select name="tahun_mulai" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            @foreach(range(date('Y')-2, date('Y')+5) as $y)
                                <option value="{{ $y }}" {{ old('tahun_mulai', $bantuan->tahun_mulai) == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Periode Selesai (Opsional) -->
            <div x-data="{ hasEnd: {{ $bantuan->bulan_selesai || $bantuan->tahun_selesai ? 'true' : 'false' }} }" class="border-t border-gray-100 pt-4">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="text-sm font-semibold text-gray-900">Selesai Periode (Opsional)</h4>
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" x-model="hasEnd" class="sr-only peer">
                        <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        <span class="ms-3 text-sm font-medium text-gray-700">Set Selesai</span>
                    </label>
                </div>

                <div x-show="hasEnd" x-transition class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Bulan</label>
                        <select name="bulan_selesai" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="">-</option>
                            @foreach(range(1, 12) as $m)
                                <option value="{{ $m }}" {{ old('bulan_selesai', $bantuan->bulan_selesai) == $m ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tahun</label>
                        <select name="tahun_selesai" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="">-</option>
                            @foreach(range(date('Y')-2, date('Y')+5) as $y)
                                <option value="{{ $y }}" {{ old('tahun_selesai', $bantuan->tahun_selesai) == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Tambahan</label>
                <textarea name="catatan" rows="2"
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('catatan', $bantuan->catatan) }}</textarea>
            </div>
        </div>

        <div class="flex items-center justify-end space-x-3 mt-6">
            <a href="{{ route('bantuan.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-save mr-2"></i>
                Simpan Perubahan
            </button>
        </div>
    </form>
@endsection
