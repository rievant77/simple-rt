@extends('layouts.admin')

@section('title', 'Data Sensus & Mutasi')
@section('header', 'Sensus & Mutasi Warga')
@section('subheader', 'Log peristiwa kependudukan (sakit, meninggal, pindah)')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Data Sensus</span>
@endsection

@section('content')
    <!-- Header Actions -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <!-- Filters -->
        <form method="GET" class="flex items-center gap-3">
            <select name="jenis" onchange="this.form.submit()" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Jenis</option>
                <option value="sakit" {{ request('jenis') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                <option value="meninggal" {{ request('jenis') == 'meninggal' ? 'selected' : '' }}>Meninggal</option>
                <option value="pindah_keluar" {{ request('jenis') == 'pindah_keluar' ? 'selected' : '' }}>Pindah Keluar</option>
                <option value="pindah_masuk" {{ request('jenis') == 'pindah_masuk' ? 'selected' : '' }}>Pindah Masuk</option>
                <option value="lainnya" {{ request('jenis') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>
        </form>

        <a href="{{ route('sensus.create') }}"
           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            <i class="fas fa-plus mr-2"></i>
            Catat Peristiwa
        </a>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Warga</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Jenis Laporan</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Keterangan</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Bukti</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($laporan as $item)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 text-sm text-gray-600">
                        {{ $item->tanggal->format('d/m/Y') }}
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center">
                            @if($item->warga->foto)
                                <img class="h-8 w-8 rounded-full object-cover mr-3 border border-gray-200" src="{{ Storage::disk('public')->url($item->warga->foto) }}" alt="">
                            @else
                                <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center mr-3 text-gray-400">
                                    <i class="fas fa-user"></i>
                                </div>
                            @endif
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $item->warga->nama }}</p>
                                <p class="text-xs text-gray-500">{{ $item->warga->nik }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        @php
                            $colors = [
                                'sakit' => 'yellow',
                                'meninggal' => 'gray', // Black badge often too stark, gray implies finality
                                'pindah_keluar' => 'orange',
                                'pindah_masuk' => 'green',
                                'lainnya' => 'blue'
                            ];
                            $labels = [
                                'sakit' => 'Sakit',
                                'meninggal' => 'Meninggal Dunia',
                                'pindah_keluar' => 'Pindah Keluar',
                                'pindah_masuk' => 'Pindah Masuk',
                                'lainnya' => 'Lainnya'
                            ];
                            $color = $colors[$item->jenis] ?? 'gray';
                            $label = $labels[$item->jenis] ?? ucfirst($item->jenis);
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $color }}-100 text-{{ $color }}-800">
                            {{ $label }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-600 max-w-xs truncate">
                        {{ $item->keterangan ?? '-' }}
                    </td>
                    <td class="px-4 py-3">
                        @if($item->bukti_foto)
                            <a href="{{ Storage::disk('public')->url($item->bukti_foto) }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-xs underline">
                                Lihat Bukti
                            </a>
                        @else
                            <span class="text-gray-400 text-xs">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        <form action="{{ route('sensus.destroy', $item) }}" method="POST" class="inline"
                              data-confirm-delete="true"
                              data-title="Hapus Laporan?"
                              data-text="Data ini akan dihapus permanen.">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                        <i class="fas fa-clipboard-list text-3xl mb-3 text-gray-300"></i>
                        <p>Belum ada data sensus</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $laporan->links() }}
    </div>
@endsection
