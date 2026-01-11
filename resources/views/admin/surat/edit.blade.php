@extends('layouts.admin')

@section('title', 'Edit Surat')
@section('header', 'Edit Surat')
@section('subheader', 'Edit data surat')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <a href="{{ route('surat.index') }}" class="hover:text-blue-600">Surat</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Edit Surat</span>
@endsection

@section('content')
    <form action="{{ route('surat.update', $surat->id) }}" method="POST" class="max-w-3xl" x-data="{ tipe: '{{ $surat->tipe }}', jenis: '{{ $surat->jenis }}' }">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6">
            <!-- Tipe Surat Display (Disabled because changing type changes structure significantly) -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tipe Surat</label>
                <div class="px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-600 font-medium">
                    @if($surat->tipe == 'personal')
                        <i class="fas fa-user mr-2"></i>Surat Personal
                    @else
                        <i class="fas fa-users mr-2"></i>Surat Publik
                    @endif
                    <input type="hidden" name="tipe" value="{{ $surat->tipe }}">
                </div>
            </div>

            <!-- Personal: Pilih Warga -->
            @if($surat->tipe == 'personal')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Warga <span class="text-red-500">*</span></label>
                <select name="warga_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Cari Nama / NIK --</option>
                    @foreach($warga as $w)
                        <option value="{{ $w->id }}" {{ (old('warga_id', $surat->warga_id) == $w->id) ? 'selected' : '' }}>
                            {{ $w->nama }} - {{ $w->nik }}
                        </option>
                    @endforeach
                </select>
                @error('warga_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            @endif

            <!-- Jenis Surat -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Surat <span class="text-red-500">*</span></label>
                <select name="jenis" x-model="jenis" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Jenis Surat --</option>
                    @if($surat->tipe == 'personal')
                        <optgroup label="Surat Personal">
                            <option value="pengantar_ktp">Surat Pengantar KTP</option>
                            <option value="pengantar_domisili">Surat Pengantar Domisili</option>
                            <option value="pengantar_nikah">Surat Pengantar Nikah</option>
                            <option value="keterangan_tidak_mampu">Surat Keterangan Tidak Mampu (SKTM)</option>
                            <option value="skds">Surat Keterangan Domisili Sementara</option>
                            <option value="lainnya">Lainnya</option>
                        </optgroup>
                    @else
                        <optgroup label="Surat Publik">
                            <option value="undangan">Surat Undangan</option>
                            <option value="pemberitahuan">Surat Pemberitahuan/Edaran</option>
                            <option value="lainnya">Lainnya</option>
                        </optgroup>
                    @endif
                </select>
                @error('jenis')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <!-- Publik: Subjek/Judul -->
            @if($surat->tipe == 'publik')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Subjek/Judul Surat <span class="text-red-500">*</span></label>
                <input type="text" name="subjek" required value="{{ old('subjek', $surat->subjek) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                       placeholder="Contoh: Undangan Rapat Bulanan RT">
                @error('subjek')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            @endif

            <!-- Publik: Detail Acara untuk Undangan -->
            <div x-show="tipe === 'publik' && jenis === 'undangan'" x-transition class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tempat Acara</label>
                    <input type="text" name="tempat_acara" value="{{ old('tempat_acara', $surat->tempat_acara) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           placeholder="Contoh: Balai RT 05">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Waktu Acara</label>
                    <input type="datetime-local" name="waktu_acara" value="{{ old('waktu_acara', $surat->waktu_acara ? $surat->waktu_acara->format('Y-m-d\TH:i') : '') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <!-- Tanggal Surat -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Surat</label>
                <input type="date" name="tanggal_surat" value="{{ old('tanggal_surat', $surat->tanggal_surat ? $surat->tanggal_surat->format('Y-m-d') : '') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Keperluan / Isi Surat -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    {{ $surat->tipe == 'personal' ? 'Keperluan' : 'Isi Pesan' }}
                    <span class="text-red-500">*</span>
                </label>
                <textarea name="keperluan" rows="6" required
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                          placeholder="Jelaskan isi surat...">{{ old('keperluan', $surat->keperluan ?? $surat->isi_surat) }}</textarea>
                @error('keperluan')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <!-- Keterangan Tambahan -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan Tambahan</label>
                <textarea name="keterangan" rows="2"
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                          placeholder="Catatan internal (opsional)">{{ old('keterangan', $surat->keterangan) }}</textarea>
            </div>
        </div>

        <div class="flex items-center justify-end space-x-3 mt-6">
            <a href="{{ route('surat.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-save mr-2"></i>
                Simpan Perubahan
            </button>
        </div>
    </form>
@endsection
