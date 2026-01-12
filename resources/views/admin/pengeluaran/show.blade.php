@extends('layouts.admin')

@section('title', 'Detail Pengeluaran')
@section('header', 'Detail Pengeluaran')
@section('subheader', $pengeluaran->judul)

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <a href="{{ route('pengeluaran.index') }}" class="hover:text-blue-600">Pengeluaran</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Detail</span>
@endsection

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold text-white">{{ $pengeluaran->judul }}</h2>
                    <p class="text-red-100 text-sm mt-1">
                        <i class="far fa-calendar-alt mr-1"></i>
                        {{ $pengeluaran->tanggal->isoFormat('dddd, D MMMM Y') }}
                    </p>
                </div>
                <div class="text-right">
                    <p class="text-red-100 text-sm">Total Pengeluaran</p>
                    <p class="text-2xl font-bold text-white">Rp {{ number_format($pengeluaran->nominal, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        {{-- Content --}}
        <div class="p-6 space-y-6">
            {{-- Info Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Kategori</label>
                    <span class="inline-flex items-center px-3 py-1 text-sm font-medium rounded-full bg-gray-100 text-gray-800">
                        {{ $pengeluaran->kategori }}
                    </span>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-1">Dicatat Oleh</label>
                    <p class="text-gray-900">{{ $pengeluaran->user->name ?? 'System' }}</p>
                    <p class="text-xs text-gray-500">{{ $pengeluaran->created_at->isoFormat('D MMM Y, HH:mm') }}</p>
                </div>
            </div>

            {{-- Keterangan --}}
            @if($pengeluaran->keterangan)
            <div>
                <label class="block text-sm font-medium text-gray-500 mb-2">Keterangan</label>
                <div class="bg-gray-50 rounded-xl p-4 text-gray-700">
                    {{ $pengeluaran->keterangan }}
                </div>
            </div>
            @endif

            {{-- Bukti Foto --}}
            <div>
                <label class="block text-sm font-medium text-gray-500 mb-2">Bukti Nota/Kuitansi</label>
                @if($pengeluaran->bukti_foto)
                    <div class="relative inline-block">
                        <img src="{{ asset($pengeluaran->bukti_foto) }}"
                             alt="Bukti Pengeluaran"
                             class="rounded-xl border border-gray-200 shadow-sm max-w-full md:max-w-md cursor-pointer hover:opacity-90 transition"
                             onclick="window.open(this.src, '_blank')">
                        <a href="{{ asset($pengeluaran->bukti_foto) }}"
                           download
                           class="absolute bottom-2 right-2 px-3 py-1.5 bg-white/90 backdrop-blur-sm text-gray-700 text-sm font-medium rounded-lg shadow hover:bg-white transition">
                            <i class="fas fa-download mr-1"></i> Download
                        </a>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Klik gambar untuk melihat ukuran penuh</p>
                @else
                    <div class="flex items-center justify-center w-full h-48 bg-gray-100 rounded-xl border-2 border-dashed border-gray-300">
                        <div class="text-center text-gray-400">
                            <i class="fas fa-image text-4xl mb-2"></i>
                            <p class="text-sm">Tidak ada bukti foto</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Actions --}}
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex items-center justify-between">
            <a href="{{ route('pengeluaran.index') }}" class="inline-flex items-center px-4 py-2 text-gray-700 hover:text-gray-900 transition">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
            @if(Auth::user()->canManageKeuangan())
            <div class="flex items-center space-x-2">
                <a href="{{ route('pengeluaran.edit', $pengeluaran) }}"
                   class="inline-flex items-center px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition">
                    <i class="fas fa-edit mr-2"></i> Edit
                </a>
                <form action="{{ route('pengeluaran.destroy', $pengeluaran) }}" method="POST" class="inline"
                      data-confirm-delete="true"
                      data-title="Hapus Pengeluaran?"
                      data-text="Pengeluaran ini akan dihapus permanen.">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition">
                        <i class="fas fa-trash mr-2"></i> Hapus
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
