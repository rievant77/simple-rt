@extends('layouts.admin')

@section('title', 'Detail KK')
@section('header', 'Kartu Keluarga')
@section('subheader', 'No. ' . $kk->no_kk)

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <a href="{{ route('kk.index') }}" class="hover:text-blue-600">Data KK</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">{{ $kk->no_kk }}</span>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Info KK -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-id-card text-blue-500 mr-2"></i>
                        Informasi Kartu Keluarga
                    </h3>
                    @if(Auth::user()->canManageWarga())
                    <a href="{{ route('kk.edit', $kk) }}" class="text-sm text-blue-600 hover:underline">
                        <i class="fas fa-edit mr-1"></i> Edit
                    </a>
                    @endif
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">No. Kartu Keluarga</p>
                        <p class="font-mono font-medium">{{ $kk->no_kk }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">RT / RW</p>
                        <p class="font-medium">{{ $kk->rt }} / {{ $kk->rw }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Jumlah Anggota</p>
                        <p class="font-medium">{{ $kk->anggota->count() }} orang</p>
                    </div>
                    <div class="col-span-2 md:col-span-3">
                        <p class="text-sm text-gray-500">Alamat</p>
                        <p class="font-medium">{{ $kk->alamat }}</p>
                        <p class="text-sm text-gray-500">{{ $kk->kelurahan }}, {{ $kk->kecamatan }}, {{ $kk->kota }}, {{ $kk->provinsi }}</p>
                    </div>
                </div>
            </div>

            <!-- Anggota Keluarga -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-users text-green-500 mr-2"></i>
                        Anggota Keluarga ({{ $kk->anggota->count() }})
                    </h3>
                    @if(Auth::user()->canManageWarga())
                    <a href="{{ route('warga.create', ['kk' => $kk->id]) }}" class="text-sm text-blue-600 hover:underline">
                        <i class="fas fa-plus mr-1"></i> Tambah Anggota
                    </a>
                    @endif
                </div>

                @if($kk->anggota->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">NIK</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">L/P</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Hubungan</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Usia</th>
                                <th class="px-3 py-2 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($kk->anggota as $anggota)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2">
                                    <div class="flex items-center">
                                        @if($anggota->is_kepala_keluarga)
                                        <i class="fas fa-crown text-yellow-500 mr-2" title="Kepala Keluarga"></i>
                                        @endif
                                        {{ $anggota->nama }}
                                    </div>
                                </td>
                                <td class="px-3 py-2 font-mono text-xs">{{ $anggota->nik }}</td>
                                <td class="px-3 py-2">
                                    <i class="fas fa-{{ $anggota->jenis_kelamin == 'L' ? 'male text-blue-500' : 'female text-pink-500' }}"></i>
                                </td>
                                <td class="px-3 py-2 capitalize">{{ str_replace('_', ' ', $anggota->hubungan_keluarga) }}</td>
                                <td class="px-3 py-2">{{ $anggota->usia }} th</td>
                                <td class="px-3 py-2 text-center">
                                    <a href="{{ route('warga.show', $anggota) }}" class="p-2 text-blue-600 hover:text-blue-700" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-gray-500 text-center py-4">Belum ada anggota keluarga</p>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Riwayat Iuran -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-money-bill-wave text-green-500 mr-2"></i>
                    Riwayat Iuran (Terakhir)
                </h3>

                @php
                    $recentIuran = $kk->iuran->sortByDesc(function($i) {
                        return $i->tahun * 100 + $i->bulan;
                    })->take(5);
                @endphp

                @if($recentIuran->count() > 0)
                <div class="space-y-2">
                    @foreach($recentIuran as $iuran)
                    <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg">
                        <div>
                            <p class="text-sm font-medium">{{ $iuran->jenisIuran->nama ?? 'Iuran' }}</p>
                            <p class="text-xs text-gray-500">{{ $iuran->bulan }}/{{ $iuran->tahun }}</p>
                        </div>
                        <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full {{ $iuran->status == 'lunas' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $iuran->status == 'lunas' ? '✓ Lunas' : '✕ Belum' }}
                        </span>
                    </div>
                    @endforeach
                </div>
                <a href="{{ route('iuran.index', ['kk' => $kk->id]) }}" class="block mt-3 text-sm text-blue-600 hover:underline text-center">
                    Lihat Semua Iuran →
                </a>
                @else
                <p class="text-gray-500 text-center py-4">Belum ada riwayat iuran</p>
                @endif
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Aksi Cepat</h3>
                <div class="space-y-2">
                    @if(Auth::user()->canManageKeuangan())
                    <a href="{{ route('iuran.create', ['kk' => $kk->id]) }}"
                       class="flex items-center px-4 py-2 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition">
                        <i class="fas fa-money-bill-wave mr-2"></i>
                        Input Pembayaran Iuran
                    </a>
                    @endif
                    @if(Auth::user()->canManageWarga())
                    <a href="{{ route('warga.create', ['kk' => $kk->id]) }}"
                       class="flex items-center px-4 py-2 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition">
                        <i class="fas fa-user-plus mr-2"></i>
                        Tambah Anggota Baru
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
