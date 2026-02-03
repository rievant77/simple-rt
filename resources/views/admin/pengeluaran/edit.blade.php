@extends('layouts.admin')

@section('title', 'Edit Pengeluaran')
@section('header', 'Edit Pengeluaran')
@section('subheader', 'Perbarui data pengeluaran')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <a href="{{ route('pengeluaran.index') }}" class="hover:text-blue-600">Pengeluaran</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Edit</span>
@endsection

@section('content')
    <form action="{{ route('pengeluaran.update', $pengeluaran) }}" method="POST" enctype="multipart/form-data" class="max-w-2xl">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
            <!-- Judul -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Judul Pengeluaran <span class="text-red-500">*</span></label>
                <input type="text" name="judul" value="{{ old('judul', $pengeluaran->judul) }}" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Kategori -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                <select name="kategori" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="Infrastruktur" {{ old('kategori', $pengeluaran->kategori) == 'Infrastruktur' ? 'selected' : '' }}>Infrastruktur</option>
                    <option value="Kebersihan" {{ old('kategori', $pengeluaran->kategori) == 'Kebersihan' ? 'selected' : '' }}>Kebersihan</option>
                    <option value="Keamanan" {{ old('kategori', $pengeluaran->kategori) == 'Keamanan' ? 'selected' : '' }}>Keamanan</option>
                    <option value="Sosial" {{ old('kategori', $pengeluaran->kategori) == 'Sosial' ? 'selected' : '' }}>Sosial/Acara</option>
                    <option value="Operasional" {{ old('kategori', $pengeluaran->kategori) == 'Operasional' ? 'selected' : '' }}>Operasional</option>
                    <option value="Lainnya" {{ old('kategori', $pengeluaran->kategori) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>

            <!-- Sumber Dana -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sumber Dana <span class="text-red-500">*</span></label>
                <select name="sumber_dana" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Sumber Dana --</option>
                    <optgroup label="Iuran">
                        @foreach(\App\Models\JenisIuran::where('is_active', true)->orderBy('nama')->get() as $jenis)
                            <option value="iuran_{{ $jenis->id }}" {{ old('sumber_dana', $pengeluaran->sumber_dana) === 'iuran_' . $jenis->id ? 'selected' : '' }}>
                                {{ $jenis->nama }}
                            </option>
                        @endforeach
                    </optgroup>
                    <optgroup label="Lainnya">
                        <option value="denda_ronda" {{ old('sumber_dana', $pengeluaran->sumber_dana) === 'denda_ronda' ? 'selected' : '' }}>Denda Ronda</option>
                    </optgroup>
                </select>
                <p class="mt-1 text-xs text-gray-500">Pilih dari mana saldo akan diambil untuk pengeluaran ini</p>
            </div>

            <!-- Nominal & Tanggal -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nominal (Rp) <span class="text-red-500">*</span></label>
                    <input type="text" name="nominal" value="{{ old('nominal', $pengeluaran->nominal) }}" required inputmode="numeric"
                           class="currency-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', $pengeluaran->tanggal->format('Y-m-d')) }}" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <!-- Keterangan -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan Detail</label>
                <textarea name="keterangan" rows="3"
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('keterangan', $pengeluaran->keterangan) }}</textarea>
            </div>

            <!-- Bukti Foto -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Bukti Foto / Nota</label>

                @if($pengeluaran->bukti_foto)
                    <div class="mb-2">
                        <p class="text-xs text-gray-500 mb-1">Foto Saat Ini:</p>
                        <img src="{{ asset($pengeluaran->bukti_foto) }}" class="h-24 rounded-lg border border-gray-200">
                    </div>
                @endif

                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-blue-500 transition cursor-pointer" onclick="document.getElementById('bukti_foto').click()">
                    <div class="space-y-1 text-center">
                        <i class="fas fa-image text-gray-400 text-3xl mb-2"></i>
                        <div class="flex text-sm text-gray-600 justify-center">
                            <label for="bukti_foto" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                <span>Ganti file</span>
                                <input id="bukti_foto" name="bukti_foto" type="file" class="sr-only" accept="image/*" onchange="previewImage(this)">
                            </label>
                        </div>
                        <p class="text-xs text-gray-500">Kosongkan jika tidak ingin mengubah</p>
                    </div>
                </div>
                <div id="image-preview" class="mt-2 hidden">
                    <p class="text-xs text-gray-500 mb-1">Preview Baru:</p>
                    <img src="" alt="Preview" class="h-32 rounded-lg border border-gray-200">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end space-x-3 mt-6">
            <a href="{{ route('pengeluaran.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-save mr-2"></i>
                Simpan Perubahan
            </button>
        </div>
    </form>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('image-preview');
            const img = preview.querySelector('img');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    img.src = e.target.result;
                    preview.classList.remove('hidden');
                }

                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection
