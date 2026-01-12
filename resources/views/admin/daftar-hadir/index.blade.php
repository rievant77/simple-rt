@extends('layouts.admin')

@section('title', 'Template Daftar Hadir')
@section('header', 'Template Daftar Hadir')
@section('subheader', 'Buat template daftar hadir dengan kolom yang dapat disesuaikan')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6" x-data="daftarHadirBuilder()">
    {{-- Form Builder --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">
            <i class="fas fa-cog text-indigo-500 mr-2"></i>Pengaturan
        </h3>

        <form id="formDaftarHadir" action="{{ route('daftar-hadir.generate') }}" method="POST" target="_blank">
            @csrf

            {{-- Header Info --}}
            <div class="space-y-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul Daftar Hadir</label>
                    <input type="text" name="judul" x-model="judul"
                           class="w-full rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500"
                           placeholder="contoh: Daftar Hadir Rapat RT 03">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                        <input type="text" name="tanggal" x-model="tanggal"
                               class="w-full rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 datepicker"
                               placeholder="Pilih tanggal">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tempat</label>
                        <input type="text" name="tempat" x-model="tempat"
                               class="w-full rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500"
                               placeholder="contoh: Balai RT 03">
                    </div>
                </div>
            </div>

            {{-- Kolom Builder --}}
            <div class="mb-6">
                <div class="flex items-center justify-between mb-3">
                    <label class="block text-sm font-medium text-gray-700">Kolom Tabel</label>
                    <button type="button" @click="tambahKolom()"
                            class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-100 transition-colors">
                        <i class="fas fa-plus mr-1"></i> Tambah Kolom
                    </button>
                </div>

                <div class="space-y-2">
                    <template x-for="(kol, index) in kolom" :key="index">
                        <div class="flex items-center gap-2 p-3 bg-gray-50 rounded-xl">
                            <div class="flex-1">
                                <input type="text" :name="'kolom['+index+'][nama]'" x-model="kol.nama"
                                       class="w-full text-sm rounded-lg border-gray-200 focus:border-indigo-500 focus:ring-indigo-500"
                                       placeholder="Nama Kolom">
                            </div>
                            <div class="w-24">
                                <div class="flex items-center">
                                    <input type="number" :name="'kolom['+index+'][lebar]'" x-model="kol.lebar"
                                           class="w-full text-sm rounded-lg border-gray-200 focus:border-indigo-500 focus:ring-indigo-500"
                                           min="5" max="80" placeholder="Lebar">
                                    <span class="ml-1 text-xs text-gray-500">%</span>
                                </div>
                            </div>
                            <button type="button" @click="hapusKolom(index)"
                                    class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                                    :class="{ 'opacity-30 cursor-not-allowed': kolom.length <= 1 }"
                                    x-show="kolom.length > 1">
                                <i class="fas fa-trash text-sm"></i>
                            </button>
                        </div>
                    </template>
                </div>

                <p class="mt-2 text-xs text-gray-500">
                    Total lebar: <span x-text="totalLebar()" :class="totalLebar() === 100 ? 'text-green-600 font-medium' : 'text-red-500 font-medium'"></span>%
                    <span x-show="totalLebar() !== 100" class="text-red-500">(harus 100%)</span>
                </p>
            </div>

            {{-- Baris Settings --}}
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Baris</label>
                    <input type="number" name="jumlah_baris" x-model="jumlahBaris"
                           class="w-full rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500"
                           min="1" max="100" placeholder="25">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tinggi Baris (px)</label>
                    <input type="number" name="tinggi_baris" x-model="tinggiBaris"
                           class="w-full rounded-xl border-gray-200 focus:border-indigo-500 focus:ring-indigo-500"
                           min="20" max="100" placeholder="35">
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex gap-3">
                <button type="submit"
                        class="flex-1 inline-flex items-center justify-center px-4 py-3 bg-gradient-to-r from-indigo-600 to-violet-600 text-white font-medium rounded-xl hover:from-indigo-700 hover:to-violet-700 transition-all shadow-lg shadow-indigo-200"
                        :disabled="totalLebar() !== 100">
                    <i class="fas fa-print mr-2"></i> Print / Cetak
                </button>
            </div>
        </form>
    </div>

    {{-- Preview --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">
            <i class="fas fa-eye text-indigo-500 mr-2"></i>Preview
        </h3>

        <div class="border border-gray-200 rounded-xl p-4 bg-gray-50 overflow-auto" style="max-height: 600px;">
            {{-- Header Preview --}}
            <div class="text-center mb-4">
                <h4 class="text-lg font-bold text-gray-900" x-text="judul || 'Judul Daftar Hadir'"></h4>
                <p class="text-sm text-gray-600" x-show="tanggal || tempat">
                    <span x-show="tanggal" x-text="'Tanggal: ' + tanggal"></span>
                    <span x-show="tanggal && tempat"> | </span>
                    <span x-show="tempat" x-text="'Tempat: ' + tempat"></span>
                </p>
            </div>

            {{-- Table Preview --}}
            <table class="w-full border-collapse border border-gray-400 text-sm">
                <thead>
                    <tr class="bg-gray-100">
                        <template x-for="(kol, idx) in kolom" :key="idx">
                            <th class="border border-gray-400 px-2 py-2 text-center font-semibold"
                                :style="'width: ' + kol.lebar + '%'"
                                x-text="kol.nama || 'Kolom ' + (idx+1)"></th>
                        </template>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="baris in parseInt(jumlahBaris) || 5" :key="baris">
                        <tr>
                            <template x-for="(kol, idx) in kolom" :key="idx">
                                <td class="border border-gray-400 px-2"
                                    :style="'height: ' + tinggiBaris + 'px'"
                                    x-text="idx === 0 && kol.nama.toLowerCase().includes('no') ? baris : ''"></td>
                            </template>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
function daftarHadirBuilder() {
    return {
        judul: 'Daftar Hadir Rapat RT',
        tanggal: '',
        tempat: '',
        kolom: [
            { nama: 'No', lebar: 8 },
            { nama: 'Nama', lebar: 42 },
            { nama: 'Tanda Tangan', lebar: 50 }
        ],
        jumlahBaris: 25,
        tinggiBaris: 35,

        tambahKolom() {
            this.kolom.push({ nama: '', lebar: 10 });
        },

        hapusKolom(index) {
            if (this.kolom.length > 1) {
                this.kolom.splice(index, 1);
            }
        },

        totalLebar() {
            return this.kolom.reduce((sum, k) => sum + parseInt(k.lebar || 0), 0);
        }
    }
}
</script>
@endpush
@endsection
