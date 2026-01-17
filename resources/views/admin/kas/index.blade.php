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
        </form>

        <div class="flex space-x-2">
            <button onclick="window.print()" class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                <i class="fas fa-print mr-2"></i> Cetak
            </button>
        </div>
    </div>

    <!-- Kas Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse datatable">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Keterangan</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase text-right">Masuk</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase text-right">Keluar</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase text-right">Saldo</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr class="bg-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-500" colspan="2">Saldo Awal</td>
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
                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                            <p>Tidak ada transaksi pada bulan ini.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-gray-50 border-t border-gray-200">
                    <tr>
                        <td colspan="2" class="px-4 py-3 text-sm font-bold text-gray-900 text-right">Total</td>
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
