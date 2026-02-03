@extends('layouts.admin')

@section('title', 'Daftar Pindah Jadwal Ronda')
@section('header', 'Daftar Pindah Jadwal')
@section('subheader', 'Warga yang pindah jadwal ronda ke hari lain')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <a href="{{ route('ronda.index') }}" class="hover:text-blue-600">Jadwal Ronda</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Daftar Pindah Jadwal</span>
@endsection

@section('content')
    <!-- Filter -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
        <form method="GET" class="flex flex-wrap items-center gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status_pengganti" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua</option>
                    <option value="belum" {{ request('status_pengganti') === 'belum' ? 'selected' : '' }}>Belum Dilaksanakan</option>
                    <option value="selesai" {{ request('status_pengganti') === 'selesai' ? 'selected' : '' }}>Sudah Dilaksanakan</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-filter mr-2"></i>Filter
                </button>
            </div>
        </form>
    </div>

    <!-- List -->
    @if($pindahList->count() > 0)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">No</th>
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Nama Warga</th>
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Jadwal Asal</th>
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Tanggal Absen</th>
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Pindah Ke</th>
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($pindahList as $index => $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm text-gray-600">
                                    {{ $pindahList->firstItem() + $index }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-gray-900">
                                        {{ $item->anggotaRonda->warga->nama_alias ?: $item->anggotaRonda->warga->nama }}
                                    </div>
                                    @if($item->anggotaRonda->warga->nama_alias)
                                        <div class="text-xs text-gray-500">{{ $item->anggotaRonda->warga->nama }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-600">
                                    {{ $item->anggotaRonda->jadwalRonda->nama ?? '-' }}
                                    <div class="text-xs text-gray-400">
                                        {{ \App\Models\JadwalRonda::labelHariMalam($item->anggotaRonda->hari_malam) }}
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-600">
                                    {{ $item->tanggal->isoFormat('dddd, D MMM Y') }}
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    @if($item->pindah_ke_tanggal)
                                        <span class="{{ $item->pindah_ke_tanggal->isPast() && $item->status_pengganti === 'belum' ? 'text-red-600 font-semibold' : 'text-gray-900' }}">
                                            {{ $item->pindah_ke_tanggal->isoFormat('dddd, D MMM Y') }}
                                        </span>
                                        @if($item->pindah_ke_tanggal->isPast() && $item->status_pengganti === 'belum')
                                            <div class="text-xs text-red-500">Sudah lewat!</div>
                                        @elseif($item->pindah_ke_tanggal->isToday())
                                            <div class="text-xs text-orange-500">Hari ini</div>
                                        @endif
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if($item->status_pengganti === 'selesai')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <i class="fas fa-check-circle mr-1"></i>
                                            Selesai
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                            <i class="fas fa-clock mr-1"></i>
                                            Belum
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if($item->status_pengganti !== 'selesai')
                                        <form action="{{ route('ronda.pindah.selesai', $item) }}" method="POST"
                                            onsubmit="return confirm('Tandai ronda pengganti sudah dilaksanakan?')">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 text-sm bg-green-600 text-white rounded-lg hover:bg-green-700">
                                                <i class="fas fa-check mr-1"></i>
                                                Selesai
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-400 text-sm">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($pindahList->hasPages())
                <div class="px-4 py-3 border-t border-gray-200">
                    {{ $pindahList->withQueryString()->links() }}
                </div>
            @endif
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center">
            <i class="fas fa-calendar-check text-4xl text-gray-300 mb-4"></i>
            <p class="text-gray-500">Tidak ada data pindah jadwal.</p>
        </div>
    @endif
@endsection
