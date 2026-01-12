@extends('layouts.admin')

@section('title', 'Edit Data')
@section('header', 'Edit Data')
@section('subheader', $kelompokRentan->jenis_label)

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <a href="{{ route('kelompok-rentan.index') }}" class="hover:text-blue-600">Kelompok Rentan</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Edit</span>
@endsection

@section('content')
<form action="{{ route('kelompok-rentan.update', $kelompokRentan) }}" method="POST" class="max-w-2xl">
    @csrf
    @method('PUT')
    <input type="hidden" name="jenis" value="{{ $kelompokRentan->jenis }}">

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6">
        <!-- Header dengan warna sesuai jenis -->
        <div class="flex items-center gap-3 pb-4 border-b">
            @if($kelompokRentan->jenis === 'balita_baru_lahir')
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-baby text-blue-600 text-xl"></i>
                </div>
            @elseif($kelompokRentan->jenis === 'ibu_hamil')
                <div class="w-12 h-12 bg-pink-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-person-pregnant text-pink-600 text-xl"></i>
                </div>
            @else
                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-wheelchair text-purple-600 text-xl"></i>
                </div>
            @endif
            <div>
                <h3 class="font-bold text-gray-900">{{ $kelompokRentan->nama_lengkap }}</h3>
                <p class="text-sm text-gray-500">Terdaftar: {{ $kelompokRentan->tanggal_pendaftaran->format('d M Y') }}</p>
            </div>
        </div>

        <!-- Status Aktif -->
        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
            <span class="text-sm font-medium text-gray-700">Status Data</span>
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ $kelompokRentan->is_active ? 'checked' : '' }}>
                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                <span class="ml-3 text-sm font-medium text-gray-700">Aktif</span>
            </label>
        </div>

        <!-- Pilih Warga (Optional) -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Hubungkan dengan Data Warga</label>
            <select name="warga_id" id="warga_select" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 select2">
                <option value="">-- Tidak Terhubung --</option>
                @foreach($wargaList as $w)
                    <option value="{{ $w->id }}" {{ $kelompokRentan->warga_id == $w->id ? 'selected' : '' }}>{{ $w->nama }} - {{ $w->nik }}</option>
                @endforeach
            </select>
        </div>

        <!-- Data Manual -->
        <div class="border-t pt-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ old('nama', $kelompokRentan->nama) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                @if($kelompokRentan->jenis !== 'ibu_hamil')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih --</option>
                        <option value="L" {{ $kelompokRentan->jenis_kelamin === 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ $kelompokRentan->jenis_kelamin === 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                @endif

                @if($kelompokRentan->jenis === 'balita_baru_lahir')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $kelompokRentan->tanggal_lahir?->format('Y-m-d')) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Ibu</label>
                    <input type="text" name="nama_ibu" value="{{ old('nama_ibu', $kelompokRentan->nama_ibu) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Ayah</label>
                    <input type="text" name="nama_ayah" value="{{ old('nama_ayah', $kelompokRentan->nama_ayah) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                @endif

                @if($kelompokRentan->jenis === 'ibu_hamil')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal HPHT</label>
                    <input type="date" name="tanggal_hpht" value="{{ old('tanggal_hpht', $kelompokRentan->tanggal_hpht?->format('Y-m-d')) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Perkiraan Lahir</label>
                    <input type="date" name="perkiraan_lahir" value="{{ old('perkiraan_lahir', $kelompokRentan->perkiraan_lahir?->format('Y-m-d')) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Kehamilan</label>
                    <select name="status_kehamilan" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="hamil" {{ $kelompokRentan->status_kehamilan === 'hamil' ? 'selected' : '' }}>Hamil</option>
                        <option value="melahirkan" {{ $kelompokRentan->status_kehamilan === 'melahirkan' ? 'selected' : '' }}>Sudah Melahirkan</option>
                        <option value="keguguran" {{ $kelompokRentan->status_kehamilan === 'keguguran' ? 'selected' : '' }}>Keguguran</option>
                    </select>
                </div>
                @endif

                @if($kelompokRentan->jenis === 'disabilitas')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Disabilitas</label>
                    <select name="jenis_disabilitas" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih --</option>
                        @foreach(['Tuna Netra', 'Tuna Rungu', 'Tuna Wicara', 'Tuna Daksa', 'Tuna Grahita', 'Tuna Laras', 'Disabilitas Ganda', 'Lainnya'] as $dis)
                            <option value="{{ $dis }}" {{ $kelompokRentan->jenis_disabilitas === $dis ? 'selected' : '' }}>{{ $dis }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan Disabilitas</label>
                    <textarea name="keterangan_disabilitas" rows="2"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('keterangan_disabilitas', $kelompokRentan->keterangan_disabilitas) }}</textarea>
                </div>
                @endif

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                    <input type="text" name="alamat" value="{{ old('alamat', $kelompokRentan->alamat) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No. HP Keluarga</label>
                    <input type="text" name="no_hp_keluarga" value="{{ old('no_hp_keluarga', $kelompokRentan->no_hp_keluarga) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Tambahan</label>
                    <textarea name="catatan" rows="2"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('catatan', $kelompokRentan->catatan) }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-end space-x-3 mt-6">
        <a href="{{ route('kelompok-rentan.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
            Batal
        </a>
        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            <i class="fas fa-save mr-2"></i>Simpan
        </button>
    </div>
</form>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Destroy existing select2 if any
    if ($('#warga_select').data('select2')) {
        $('#warga_select').select2('destroy');
    }

    // Initialize specific select2 based on User Request
    $('#warga_select').select2({
        placeholder: 'Pilih warga...',
        allowClear: true,
        width: '100%'
    });
});
</script>
@endpush
