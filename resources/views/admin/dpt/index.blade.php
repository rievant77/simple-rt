@extends('layouts.admin')

@section('title', 'Daftar Pemilih Tetap')
@section('header', 'Daftar Pemilih Tetap (DPT)')
@section('subheader', 'Data warga yang berhak memilih')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">DPT</span>
@endsection

@section('content')
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-blue-500 rounded-xl shadow-lg p-5 text-white">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-blue-100 text-sm font-medium uppercase tracking-wider">Total Pemilih</p>
                    <p class="text-3xl font-bold mt-1">{{ number_format($totalDpt) }}</p>
                </div>
                <div class="bg-blue-400 p-3 rounded-lg bg-opacity-30">
                    <i class="fas fa-vote-yea text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 text-sm text-blue-100">
                <i class="fas fa-info-circle mr-1"></i> Usia ≥ 17 th atau sudah menikah
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm font-medium uppercase">Laki-Laki</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($totalL) }}</p>
                </div>
                <div class="bg-blue-50 text-blue-600 p-3 rounded-lg">
                    <i class="fas fa-mars text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 w-full bg-gray-100 rounded-full h-1.5 dark:bg-gray-700">
                <div class="bg-blue-600 h-1.5 rounded-full" style="width: {{ $totalDpt > 0 ? ($totalL / $totalDpt) * 100 : 0 }}%"></div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm font-medium uppercase">Perempuan</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($totalP) }}</p>
                </div>
                <div class="bg-pink-50 text-pink-600 p-3 rounded-lg">
                    <i class="fas fa-venus text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 w-full bg-gray-100 rounded-full h-1.5 dark:bg-gray-700">
                <div class="bg-pink-600 h-1.5 rounded-full" style="width: {{ $totalDpt > 0 ? ($totalP / $totalDpt) * 100 : 0 }}%"></div>
            </div>
        </div>
    </div>

    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <form method="GET" class="flex flex-col md:flex-row gap-3 flex-1">
            <div class="relative flex-1 max-w-sm">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari Nama / NIK..."
                       class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            </div>

            <select name="jk" onchange="this.form.submit()" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">-- Semua Gender --</option>
                <option value="L" {{ request('jk') == 'L' ? 'selected' : '' }}>Laki-Laki</option>
                <option value="P" {{ request('jk') == 'P' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </form>

        <div class="flex items-center space-x-2">
            <a href="{{ route('dpt.export') }}" target="_blank"
               class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                <i class="fas fa-print mr-2"></i>
                Print
            </a>
            <a href="{{ route('dpt.export.excel') }}"
               class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                <i class="fas fa-file-excel mr-2"></i>
                Export Excel
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse datatable">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">NIK</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Nama Lengkap</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Jenis Kelamin</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Usia</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Alamat</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($dpt as $w)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 text-sm font-mono text-gray-600">
                            {{ substr($w->nik, 0, 6) . '...' . substr($w->nik, -4) }}
                        </td>
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">
                            {{ $w->nama }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            {{ $w->jenis_kelamin == 'L' ? 'Laki-Laki' : 'Perempuan' }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900">
                            {{ $w->usia }} Tahun
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            {{ $w->alamat_ktp }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                                Memenuhi Syarat
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                            <p>Tidak ada data pemilih yang ditemukan.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-gray-200">
            {{ $dpt->links() }}
        </div>
    </div>
@endsection
