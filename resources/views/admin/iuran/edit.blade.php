@extends('layouts.admin')

@section('title', 'Edit Iuran')
@section('header', 'Edit Data Iuran')
@section('subheader', 'Perbarui data pembayaran')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <a href="{{ route('iuran.index') }}" class="hover:text-blue-600">Iuran</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Edit</span>
@endsection

@section('content')
    <form action="{{ route('iuran.update', $iuran) }}" method="POST" class="max-w-2xl">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
            <!-- Read-only Info -->
            <div class="bg-gray-50 rounded-lg p-4 border border-gray-100">
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500">Warga / KK</p>
                        <p class="font-medium text-gray-900">{{ $iuran->kartuKeluarga->kepalaKeluarga->nama }}</p>
                        <p class="text-xs text-gray-500">{{ $iuran->kartuKeluarga->no_kk }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Periode</p>
                        <p class="font-medium text-gray-900">
                            @if($iuran->jenisIuran->periode === 'hari')
                                {{ $iuran->tanggal ? $iuran->tanggal->format('d F Y') : '-' }}
                            @elseif($iuran->jenisIuran->periode === 'minggu')
                                Minggu Ke-{{ $iuran->minggu }}, {{ \Carbon\Carbon::create()->month($iuran->bulan)->isoFormat('MMMM') }} {{ $iuran->tahun }}
                            @else
                                {{ \Carbon\Carbon::create()->month($iuran->bulan)->isoFormat('MMMM') }} {{ $iuran->tahun }}
                            @endif
                        </p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-gray-500">Jenis Iuran</p>
                        <p class="font-medium text-gray-900">{{ $iuran->jenisIuran->nama }}</p>
                    </div>
                </div>
            </div>

            <!-- Editable Fields -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nominal (Rp) <span class="text-red-500">*</span></label>
                <input type="text" name="nominal" value="{{ old('nominal', $iuran->nominal) }}" required inputmode="numeric"
                       class="currency-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status Pembayaran <span class="text-red-500">*</span></label>
                <select name="status" id="status" required onchange="toggleTanggalBayar()"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="lunas" {{ old('status', $iuran->status) == 'lunas' ? 'selected' : '' }}>Lunas</option>
                    <option value="belum_bayar" {{ old('status', $iuran->status) == 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
                </select>
            </div>

            <div id="tanggal_bayar_wrapper">
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Bayar</label>
                <input type="date" name="tanggal_bayar" value="{{ old('tanggal_bayar', $iuran->tanggal_bayar ? $iuran->tanggal_bayar->format('Y-m-d') : date('Y-m-d')) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                <textarea name="catatan" rows="3"
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('catatan', $iuran->catatan) }}</textarea>
            </div>
        </div>

        <div class="flex items-center justify-end space-x-3 mt-6">
            <a href="{{ route('iuran.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-save mr-2"></i>
                Simpan Perubahan
            </button>
        </div>
    </form>

    <script>
        function toggleTanggalBayar() {
            const status = document.getElementById('status').value;
            const wrapper = document.getElementById('tanggal_bayar_wrapper');

            if (status === 'belum_bayar') {
                wrapper.style.display = 'none';
            } else {
                wrapper.style.display = 'block';
            }
        }

        // Initialize on load
        document.addEventListener('DOMContentLoaded', function() {
            toggleTanggalBayar();
        });
    </script>
@endsection
