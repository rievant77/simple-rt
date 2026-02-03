@extends('layouts.admin')

@section('title', 'Buku Kas Umum')
@section('header', 'Buku Kas Umum')
@section('subheader', 'Rekapitulasi pemasukan dan pengeluaran RT')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Buku Kas</span>
@endsection

@section('content')
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm font-medium text-gray-500">Saldo Awal</p>
            <p class="text-lg font-bold text-gray-900 mt-1">Rp {{ number_format($saldoAwal, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm font-medium text-gray-500">Pemasukan (Bulan Ini)</p>
            <p class="text-lg font-bold text-green-600 mt-1">+ Rp {{ number_format($totalMasuk, 0, ',', '.') }}</p>
            @if($sumber === 'semua')
                <div class="text-xs text-gray-500 mt-1 space-y-0.5 max-h-24 overflow-y-auto">
                    @foreach($jenisIuranList as $jenis)
                        @if(isset($totalPerJenisIuran[$jenis->id]) && $totalPerJenisIuran[$jenis->id] > 0)
                            <div class="flex justify-between">
                                <span>{{ $jenis->nama }}:</span>
                                <span class="font-medium">Rp {{ number_format($totalPerJenisIuran[$jenis->id], 0, ',', '.') }}</span>
                            </div>
                        @endif
                    @endforeach
                    @if($totalMasukDenda > 0)
                        <div class="flex justify-between text-purple-600">
                            <span>Denda Ronda:</span>
                            <span class="font-medium">Rp {{ number_format($totalMasukDenda, 0, ',', '.') }}</span>
                        </div>
                    @endif
                </div>
            @endif
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <p class="text-sm font-medium text-gray-500">Pengeluaran (Bulan Ini)</p>
            <p class="text-lg font-bold text-red-600 mt-1">- Rp {{ number_format($totalKeluar, 0, ',', '.') }}</p>
        </div>
        <div class="bg-blue-50 rounded-xl border border-blue-200 p-4">
            <p class="text-sm font-medium text-blue-800">Saldo Akhir</p>
            <p class="text-xl font-bold text-blue-900 mt-1">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <form method="GET" class="flex flex-col md:flex-row gap-3 flex-1">
            <!-- Filter Bulan -->
            <select name="bulan" onchange="this.form.submit()" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                @foreach(range(1, 12) as $m)
                    <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
                    </option>
                @endforeach
            </select>

            <!-- Filter Tahun -->
            <select name="tahun" onchange="this.form.submit()" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                @foreach(range(date('Y'), date('Y')-2) as $y)
                    <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>

            <!-- Filter Sumber Dana -->
            <select name="sumber" onchange="this.form.submit()" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="semua" {{ $sumber === 'semua' ? 'selected' : '' }}>Semua Sumber</option>
                <optgroup label="Iuran">
                    @foreach($jenisIuranList as $jenis)
                        <option value="iuran_{{ $jenis->id }}" {{ $sumber === 'iuran_' . $jenis->id ? 'selected' : '' }}>
                            {{ $jenis->nama }}
                        </option>
                    @endforeach
                </optgroup>
                <optgroup label="Lainnya">
                    <option value="denda_ronda" {{ $sumber === 'denda_ronda' ? 'selected' : '' }}>Denda Ronda</option>
                </optgroup>
            </select>
        </form>

        <div class="flex space-x-2">
            <a href="{{ route('kas.export', ['bulan' => $bulan, 'tahun' => $tahun, 'sumber' => $sumber]) }}"
               class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                <i class="fas fa-file-excel mr-2"></i> Export Excel
            </a>
            <a href="{{ route('kas.exportPdf', ['bulan' => $bulan, 'tahun' => $tahun, 'sumber' => $sumber]) }}"
               class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                <i class="fas fa-file-pdf mr-2"></i> Export PDF
            </a>
        </div>
    </div>

    <!-- Kas Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Sumber</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Keterangan</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase text-right">Masuk</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase text-right">Keluar</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase text-right">Saldo</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr class="bg-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-500" colspan="3">Saldo Awal</td>
                        <td class="px-4 py-3 text-sm font-mono text-right">-</td>
                        <td class="px-4 py-3 text-sm font-mono text-right">-</td>
                        <td class="px-4 py-3 text-sm font-bold font-mono text-right text-blue-600">
                            Rp {{ number_format($saldoAwal, 0, ',', '.') }}
                        </td>
                    </tr>

                    @forelse($transaksiData as $t)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 text-sm text-gray-600">
                            {{ $t['tanggal'] ? \Carbon\Carbon::parse($t['tanggal'])->format('d/m/Y') : '-' }}
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $sumberColor = match($t['sumber'] ?? 'unknown') {
                                    'iuran' => 'bg-green-100 text-green-800',
                                    'denda_ronda' => 'bg-purple-100 text-purple-800',
                                    'pengeluaran' => 'bg-red-100 text-red-800',
                                    default => 'bg-gray-100 text-gray-800',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $sumberColor }}">
                                {{ $t['sumber_label'] ?? '-' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900">
                            {{ $t['keterangan'] }}
                        </td>
                        <td class="px-4 py-3 text-sm font-mono text-right text-green-600">
                            {{ $t['masuk'] > 0 ? 'Rp ' . number_format($t['masuk'], 0, ',', '.') : '-' }}
                        </td>
                        <td class="px-4 py-3 text-sm font-mono text-right text-red-600">
                            {{ $t['keluar'] > 0 ? 'Rp ' . number_format($t['keluar'], 0, ',', '.') : '-' }}
                        </td>
                        <td class="px-4 py-3 text-sm font-bold font-mono text-right text-gray-900">
                            Rp {{ number_format($t['saldo'], 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                            <p>Tidak ada transaksi pada bulan ini.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-gray-50 border-t border-gray-200">
                    <tr>
                        <td colspan="3" class="px-4 py-3 text-sm font-bold text-gray-900 text-right">Total</td>
                        <td class="px-4 py-3 text-sm font-bold font-mono text-right text-green-600">
                            Rp {{ number_format($totalMasuk, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 text-sm font-bold font-mono text-right text-red-600">
                            Rp {{ number_format($totalKeluar, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 text-sm font-bold font-mono text-right text-blue-900">
                            Rp {{ number_format($saldoAkhir, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection
