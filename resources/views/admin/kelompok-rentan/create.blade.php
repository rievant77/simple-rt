@extends('layouts.admin')

@section('title', 'Tambah ' . ($jenis === 'balita_baru_lahir' ? 'Bayi Baru Lahir' : ($jenis === 'ibu_hamil' ? 'Ibu Hamil' : 'Disabilitas')))
@section('header', 'Tambah Data')
@section('subheader', $jenis === 'balita_baru_lahir' ? 'Bayi Baru Lahir / Belum Masuk KK' : ($jenis === 'ibu_hamil' ? 'Data Ibu Hamil' : 'Data Disabilitas'))

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <a href="{{ route('kelompok-rentan.index') }}" class="hover:text-blue-600">Kelompok Rentan</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Tambah</span>
@endsection

@section('content')
<form action="{{ route('kelompok-rentan.store') }}" method="POST" class="max-w-2xl">
    @csrf
    <input type="hidden" name="jenis" value="{{ $jenis }}">

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6">
        <!-- Header dengan warna sesuai jenis -->
        <div class="flex items-center gap-3 pb-4 border-b">
            @if($jenis === 'balita_baru_lahir')
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-baby text-blue-600 text-xl"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900">Bayi Baru Lahir</h3>
                    <p class="text-sm text-gray-500">Data bayi yang belum terdaftar di KK</p>
                </div>
            @elseif($jenis === 'ibu_hamil')
                <div class="w-12 h-12 bg-pink-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-person-pregnant text-pink-600 text-xl"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900">Ibu Hamil</h3>
                    <p class="text-sm text-gray-500">Data ibu yang sedang hamil</p>
                </div>
            @else
                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-wheelchair text-purple-600 text-xl"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900">Data Disabilitas</h3>
                    <p class="text-sm text-gray-500">Data warga penyandang disabilitas</p>
                </div>
            @endif
        </div>

        <!-- Pilih Warga (Optional) -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Hubungkan dengan Data Warga (Opsional)</label>
            <select name="warga_id" id="warga_select" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 select2">
                <option value="">-- Tidak Terhubung / Data Baru --</option>
                @foreach($wargaList as $w)
                    <option value="{{ $w->id }}">{{ $w->nama }} - {{ $w->nik }}</option>
                @endforeach
            </select>
            <p class="text-xs text-gray-500 mt-1">Jika data sudah ada di sistem, pilih warga terkait.</p>
        </div>

        <!-- Data Manual -->
        <div class="border-t pt-4">
            <p class="text-sm font-medium text-gray-700 mb-3">Atau isi data manual:</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ old('nama') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           placeholder="{{ $jenis === 'balita_baru_lahir' ? 'Nama bayi' : ($jenis === 'ibu_hamil' ? 'Nama ibu hamil' : 'Nama penyandang') }}">
                    @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                @if($jenis !== 'ibu_hamil')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih --</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                @endif

                @if($jenis === 'balita_baru_lahir')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Ibu</label>
                    <input type="text" name="nama_ibu" value="{{ old('nama_ibu') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Ayah</label>
                    <input type="text" name="nama_ayah" value="{{ old('nama_ayah') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                @endif

                @if($jenis === 'ibu_hamil')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal HPHT <span class="text-gray-400">(Hari Pertama Haid Terakhir)</span></label>
                    <input type="date" name="tanggal_hpht" value="{{ old('tanggal_hpht') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-gray-500 mt-1">Perkiraan lahir akan dihitung otomatis (+280 hari)</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Perkiraan Lahir (Opsional)</label>
                    <input type="date" name="perkiraan_lahir" value="{{ old('perkiraan_lahir') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Kehamilan</label>
                    <select name="status_kehamilan" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="hamil" selected>Hamil</option>
                        <option value="melahirkan">Sudah Melahirkan</option>
                        <option value="keguguran">Keguguran</option>
                    </select>
                </div>
                @endif

                @if($jenis === 'disabilitas')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Disabilitas</label>
                    <select name="jenis_disabilitas" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih --</option>
                        <option value="Tuna Netra">Tuna Netra (Penglihatan)</option>
                        <option value="Tuna Rungu">Tuna Rungu (Pendengaran)</option>
                        <option value="Tuna Wicara">Tuna Wicara (Bicara)</option>
                        <option value="Tuna Daksa">Tuna Daksa (Fisik/Motorik)</option>
                        <option value="Tuna Grahita">Tuna Grahita (Intelektual)</option>
                        <option value="Tuna Laras">Tuna Laras (Emosi/Perilaku)</option>
                        <option value="Disabilitas Ganda">Disabilitas Ganda</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan Disabilitas</label>
                    <textarea name="keterangan_disabilitas" rows="2"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                              placeholder="Jelaskan kondisi disabilitas...">{{ old('keterangan_disabilitas') }}</textarea>
                </div>
                @endif

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                    <input type="text" name="alamat" value="{{ old('alamat') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No. HP Keluarga</label>
                    <input type="text" name="no_hp_keluarga" value="{{ old('no_hp_keluarga') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           placeholder="08xxxxxxxxxx">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Tambahan</label>
                    <textarea name="catatan" rows="2"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                              placeholder="Catatan lainnya...">{{ old('catatan') }}</textarea>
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
    // Destroy existing select2 if any to prevent duplicates
    if ($('#warga_select').data('select2')) {
        $('#warga_select').select2('destroy');
    }

    // Initialize specific select2
    $('#warga_select').select2({
        placeholder: 'Pilih warga...',
        allowClear: true,
        width: '100%'
    });
});
</script>
@endpush
