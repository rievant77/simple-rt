@extends('layouts.admin')

@section('title', 'Buat Surat')
@section('header', 'Buat Surat')
@section('subheader', 'Buat surat baru')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <a href="{{ route('surat.index') }}" class="hover:text-blue-600">Surat</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Buat Baru</span>
@endsection

@section('content')
    <form action="{{ route('surat.store') }}" method="POST" class="max-w-3xl" x-data="{ tipe: 'personal', jenis: '' }">
        @csrf

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6">
            <!-- Tipe Surat Toggle -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tipe Surat</label>
                <div class="grid grid-cols-2 gap-0 rounded-lg overflow-hidden border border-gray-300">
                    <button type="button" @click="tipe = 'personal'"
                            :class="tipe === 'personal' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50'"
                            class="px-4 py-3 font-medium transition-colors text-center">
                        <i class="fas fa-user mr-2"></i>Surat Personal
                        <span class="block text-xs mt-1 opacity-75">Untuk 1 warga (KTP, SKTM, dll)</span>
                    </button>
                    <button type="button" @click="tipe = 'publik'"
                            :class="tipe === 'publik' ? 'bg-green-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50'"
                            class="px-4 py-3 font-medium transition-colors text-center">
                        <i class="fas fa-users mr-2"></i>Surat Publik
                        <span class="block text-xs mt-1 opacity-75">Untuk semua warga (Undangan, Edaran)</span>
                    </button>
                </div>
                <input type="hidden" name="tipe" :value="tipe">
            </div>

            <!-- Personal: Pilih Warga -->
            <div x-show="tipe === 'personal'" x-transition>
                <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Warga <span class="text-red-500">*</span></label>
                <select name="warga_id" :required="tipe === 'personal'" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Cari Nama / NIK --</option>
                    @foreach($warga as $w)
                        <option value="{{ $w->id }}" {{ (old('warga_id') == $w->id || request('warga') == $w->id) ? 'selected' : '' }}>
                            {{ $w->nama }} - {{ $w->nik }}
                        </option>
                    @endforeach
                </select>
                @error('warga_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <!-- Jenis Surat -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Surat <span class="text-red-500">*</span></label>
                <select name="jenis" x-model="jenis" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Jenis Surat --</option>
                    <!-- Personal Letters -->
                    <template x-if="tipe === 'personal'">
                        <optgroup label="Surat Personal">
                            <option value="pengantar_ktp">Surat Pengantar KTP</option>
                            <option value="pengantar_domisili">Surat Pengantar Domisili</option>
                            <option value="pengantar_nikah">Surat Pengantar Nikah</option>
                            <option value="keterangan_tidak_mampu">Surat Keterangan Tidak Mampu (SKTM)</option>
                            <option value="skds">Surat Keterangan Domisili Sementara</option>
                            <option value="lainnya">Lainnya</option>
                        </optgroup>
                    </template>
                    <!-- Public Letters -->
                    <template x-if="tipe === 'publik'">
                        <optgroup label="Surat Publik">
                            <option value="undangan">Surat Undangan</option>
                            <option value="pemberitahuan">Surat Pemberitahuan/Edaran</option>
                            <option value="lainnya">Lainnya</option>
                        </optgroup>
                    </template>
                </select>
                @error('jenis')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <!-- Publik: Subjek/Judul -->
            <div x-show="tipe === 'publik'" x-transition>
                <label class="block text-sm font-medium text-gray-700 mb-1">Subjek/Judul Surat <span class="text-red-500">*</span></label>
                <input type="text" name="subjek" :required="tipe === 'publik'" value="{{ old('subjek') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                       placeholder="Contoh: Undangan Rapat Bulanan RT">
                @error('subjek')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <!-- Publik: Detail Acara untuk Undangan -->
            <div x-show="tipe === 'publik' && jenis === 'undangan'" x-transition class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tempat Acara</label>
                    <input type="text" name="tempat_acara" value="{{ old('tempat_acara') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           placeholder="Contoh: Balai RT 05">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Waktu Acara</label>
                    <input type="datetime-local" name="waktu_acara" value="{{ old('waktu_acara') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <!-- Tanggal Surat (Optional) -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Surat</label>
                <input type="date" name="tanggal_surat" value="{{ old('tanggal_surat', date('Y-m-d')) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <p class="text-xs text-gray-500 mt-1">Kosongkan untuk menggunakan tanggal hari ini.</p>
            </div>

            <!-- Keperluan / Isi Surat -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <span x-text="tipe === 'personal' ? 'Keperluan' : 'Isi Pesan'"></span>
                    <span class="text-red-500">*</span>
                </label>
                <textarea name="keperluan" rows="4" required
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                          :placeholder="tipe === 'personal' ? 'Jelaskan keperluan pembuatan surat...' : 'Isi pesan undangan/pengumuman...'">{{ old('keperluan') }}</textarea>
                @error('keperluan')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <!-- Keterangan Tambahan -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan Tambahan</label>
                <textarea name="keterangan" rows="2"
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                          placeholder="Catatan internal (opsional)">{{ old('keterangan') }}</textarea>
            </div>

            <!-- Pilihan Penandatangan -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Penandatangan Surat <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <label class="relative flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50 transition has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50">
                        <input type="radio" name="penandatangan" value="ketua" class="sr-only peer" checked>
                        <div class="flex items-center">
                            <div class="w-4 h-4 border-2 border-gray-300 rounded-full mr-3 peer-checked:border-blue-500 peer-checked:bg-blue-500 flex items-center justify-center">
                                <div class="w-2 h-2 bg-white rounded-full hidden peer-checked:block"></div>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">Ketua RT</p>
                                <p class="text-xs text-gray-500">Ditandatangani Ketua RT</p>
                            </div>
                        </div>
                        <i class="fas fa-user-tie text-blue-500 ml-auto"></i>
                    </label>

                    <label class="relative flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50 transition has-[:checked]:border-green-500 has-[:checked]:bg-green-50">
                        <input type="radio" name="penandatangan" value="wakil" class="sr-only peer">
                        <div class="flex items-center">
                            <div class="w-4 h-4 border-2 border-gray-300 rounded-full mr-3 peer-checked:border-green-500 peer-checked:bg-green-500 flex items-center justify-center">
                                <div class="w-2 h-2 bg-white rounded-full hidden peer-checked:block"></div>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">Wakil RT</p>
                                <p class="text-xs text-gray-500">Ditandatangani Wakil RT</p>
                            </div>
                        </div>
                        <i class="fas fa-user text-green-500 ml-auto"></i>
                    </label>

                    <label class="relative flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50 transition has-[:checked]:border-purple-500 has-[:checked]:bg-purple-50">
                        <input type="radio" name="penandatangan" value="keduanya" class="sr-only peer">
                        <div class="flex items-center">
                            <div class="w-4 h-4 border-2 border-gray-300 rounded-full mr-3 peer-checked:border-purple-500 peer-checked:bg-purple-500 flex items-center justify-center">
                                <div class="w-2 h-2 bg-white rounded-full hidden peer-checked:block"></div>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">Keduanya</p>
                                <p class="text-xs text-gray-500">Ketua RT & Wakil RT</p>
                            </div>
                        </div>
                        <i class="fas fa-users text-purple-500 ml-auto"></i>
                    </label>
                </div>
            </div>

            <!-- Info box -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-sm text-blue-800">
                <i class="fas fa-info-circle mr-2"></i>
                Kop surat dan tanda tangan akan menggunakan pengaturan global.
                @if(Auth::user()->isKetuaRt() || Auth::user()->canManageUsers())
                <a href="{{ route('settings.index') }}" class="underline font-medium ml-1">Ubah pengaturan →</a>
                @endif
            </div>
        </div>

        <div class="flex items-center justify-end space-x-3 mt-6">
            <a href="{{ route('surat.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-paper-plane mr-2"></i>
                Buat Surat
            </button>
        </div>
    </form>
@endsection
