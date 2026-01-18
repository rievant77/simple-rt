@extends('layouts.admin')

@section('title', 'Detail Jadwal Ronda')
@section('header', $ronda->nama)
@section('subheader', 'Detail jadwal ronda')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <a href="{{ route('ronda.index') }}" class="hover:text-blue-600">Jadwal Ronda</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Detail</span>
@endsection

@section('content')
    <!-- Info Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-gray-900">{{ $ronda->nama }}</h2>
                <div class="flex flex-wrap items-center gap-4 mt-2 text-sm text-gray-600">
                    <span>
                        <i class="fas fa-calendar mr-1"></i>
                        {{ $ronda->periode_mulai->format('d M Y') }}
                        @if ($ronda->periode_selesai)
                            - {{ $ronda->periode_selesai->format('d M Y') }}
                        @endif
                    </span>
                    <span>
                        <i class="fas fa-clock mr-1"></i>
                        {{ \Carbon\Carbon::parse($ronda->waktu_mulai)->format('H:i') }} -
                        {{ \Carbon\Carbon::parse($ronda->waktu_selesai)->format('H:i') }}
                    </span>
                    @if ($ronda->lokasi)
                        <span>
                            <i class="fas fa-map-marker-alt mr-1"></i>
                            {{ $ronda->lokasi }}
                        </span>
                    @endif
                </div>
            </div>
            <div class="flex items-center space-x-2 flex-wrap gap-2">
                <a href="{{ route('ronda.kehadiran', $ronda) }}"
                    class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                    <i class="fas fa-clipboard-check mr-2"></i>
                    Input Kehadiran
                </a>
                <a href="{{ route('ronda.print', $ronda) }}" target="_blank"
                    class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                    <i class="fas fa-file-pdf mr-2"></i>
                    Cetak PDF
                </a>
                @if (Auth::user()->canManageWarga())
                    <a href="{{ route('ronda.edit', $ronda) }}"
                        class="inline-flex items-center px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition">
                        <i class="fas fa-edit mr-2"></i>
                        Edit
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Jadwal Per Malam -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">
            <i class="fas fa-users text-blue-500 mr-2"></i>
            Jadwal Per Malam
        </h3>

        <!-- Row 1: Senin - Kamis -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            @foreach(['senin', 'selasa', 'rabu', 'kamis'] as $hari)
                <div class="border border-gray-200 rounded-lg overflow-hidden">
                    <div class="bg-blue-600 text-white text-center py-2 font-semibold">
                        {{ \App\Models\JadwalRonda::labelHariMalam($hari) }}
                    </div>
                    <div class="p-3">
                        @forelse($jadwalPerHari[$hari] as $anggota)
                            <div class="flex items-center py-1">
                                <span class="text-red-600 font-bold w-6">{{ $anggota->urutan }}</span>
                                <span class="text-gray-800">{{ $anggota->nama_display }}</span>
                            </div>
                        @empty
                            <p class="text-gray-400 text-sm text-center py-2">Belum ada anggota</p>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Row 2: Jumat - Minggu -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach(['jumat', 'sabtu', 'minggu'] as $hari)
                <div class="border border-gray-200 rounded-lg overflow-hidden">
                    <div class="bg-blue-600 text-white text-center py-2 font-semibold">
                        {{ \App\Models\JadwalRonda::labelHariMalam($hari) }}
                    </div>
                    <div class="p-3">
                        @forelse($jadwalPerHari[$hari] as $anggota)
                            <div class="flex items-center py-1">
                                <span class="text-red-600 font-bold w-6">{{ $anggota->urutan }}</span>
                                <span class="text-gray-800">{{ $anggota->nama_display }}</span>
                            </div>
                        @empty
                            <p class="text-gray-400 text-sm text-center py-2">Belum ada anggota</p>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Quick Links -->
    <div class="mt-6 flex items-center justify-between">
        <a href="{{ route('ronda.index') }}" class="inline-flex items-center text-gray-600 hover:text-gray-800">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Daftar
        </a>
        <a href="{{ route('denda-ronda.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800">
            <i class="fas fa-money-bill-wave mr-2"></i>
            Lihat Denda Ronda
        </a>
    </div>
@endsection
