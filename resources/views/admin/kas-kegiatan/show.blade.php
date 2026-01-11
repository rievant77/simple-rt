@extends('layouts.admin')

@section('title', 'Detail Kegiatan')
@section('header', $kasKegiatan->nama)
@section('subheader', 'Detail keuangan kegiatan')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <a href="{{ route('kas-kegiatan.index') }}" class="hover:text-blue-600">Kas Kegiatan</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Detail</span>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Info & Form -->
        <div class="space-y-6">
            <!-- Info Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex justify-between items-start mb-4">
                    <h3 class="text-lg font-bold text-gray-900">Informasi Kegiatan</h3>
                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $kasKegiatan->status == 'aktif' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ ucfirst($kasKegiatan->status) }}
                    </span>
                </div>

                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-500">Periode</p>
                        <p class="font-medium">
                            {{ $kasKegiatan->tanggal_mulai->format('d M Y') }}
                            @if($kasKegiatan->tanggal_selesai)
                             - {{ $kasKegiatan->tanggal_selesai->format('d M Y') }}
                            @else
                             - Selesai
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Deskripsi</p>
                        <p class="text-sm text-gray-700">{{ $kasKegiatan->deskripsi ?? '-' }}</p>
                    </div>

                    <div class="pt-4 border-t border-gray-100">
                        <p class="text-sm text-gray-500 mb-1">Saldo Saat Ini</p>
                        <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($kasKegiatan->saldo, 0, ',', '.') }}</p>
                        <p class="text-xs text-gray-500 mt-1">Termasuk saldo awal: Rp {{ number_format($kasKegiatan->saldo_awal, 0, ',', '.') }}</p>
                    </div>
                </div>

                @if(Auth::user()->canManageKeuangan())
                <div class="mt-6 pt-4 border-t border-gray-100 grid grid-cols-2 gap-3">
                    <a href="{{ route('kas-kegiatan.edit', $kasKegiatan) }}" class="flex items-center justify-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-sm">
                        Edit Info
                    </a>
                    @if($kasKegiatan->status == 'aktif')
                    <form action="{{ route('kas-kegiatan.update', $kasKegiatan) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="nama_kegiatan" value="{{ $kasKegiatan->nama_kegiatan }}">
                        <input type="hidden" name="tanggal_mulai" value="{{ $kasKegiatan->tanggal_mulai->format('Y-m-d') }}">
                        <input type="hidden" name="status" value="selesai">
                        <button type="submit" class="w-full flex items-center justify-center px-4 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 text-sm" onclick="return confirm('Tandai kegiatan ini sebagai Selesai?')">
                            Selesaikan
                        </button>
                    </form>
                    @endif
                </div>
                @endif
            </div>

            <!-- Form Transaksi -->
            @if($kasKegiatan->status == 'aktif' && Auth::user()->canManageKeuangan())
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Input Transaksi</h3>
                <form action="{{ route('kas-kegiatan.transaksi.store', $kasKegiatan) }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Transaksi</label>
                        <div class="flex space-x-4">
                            <label class="flex items-center">
                                <input type="radio" name="jenis" value="masuk" class="mr-2" checked>
                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs font-bold">MASUK</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="jenis" value="keluar" class="mr-2">
                                <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-bold">KELUAR</span>
                            </label>
                        </div>
                    </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nominal (Rp)</label>
                    <input type="text" name="nominal" required inputmode="numeric" class="currency-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>


                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                        <input type="text" name="keterangan" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Contoh: Sumbangan warga, Beli konsumsi">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        Simpan Transaksi
                    </button>
                </form>
            </div>
            @endif
        </div>

        <!-- Transaction List -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="font-bold text-gray-900">Riwayat Transaksi</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-white border-b border-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Keterangan</th>
                                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase text-right">Masuk</th>
                                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase text-right">Keluar</th>
                                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($transaksi as $t)
                            <tr class="hover:bg-gray-50 transition relative group">
                                <td class="px-4 py-3 text-sm text-gray-600">
                                    {{ $t->tanggal->format('d/m/Y') }}
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-900">
                                    {{ $t->keterangan }}
                                    <div class="text-xs text-gray-400">{{ $t->user->name ?? 'System' }}</div>
                                </td>
                                <td class="px-4 py-3 text-sm font-mono text-right text-green-600">
                                    {{ $t->jenis == 'masuk' ? number_format($t->nominal, 0, ',', '.') : '-' }}
                                </td>
                                <td class="px-4 py-3 text-sm font-mono text-right text-red-600">
                                    {{ $t->jenis == 'keluar' ? number_format($t->nominal, 0, ',', '.') : '-' }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @if($kasKegiatan->status == 'aktif' && Auth::user()->canManageKeuangan())
                                    <form action="{{ route('kas-kegiatan.transaksi.destroy', [$kasKegiatan, $t]) }}" method="POST"
                                          data-confirm-delete="true"
                                          data-title="Hapus Transaksi?"
                                          data-text="Transaksi sebesar Rp {{ number_format($t->nominal, 0, ',', '.') }} akan dihapus.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-gray-400 hover:text-red-500 opacity-0 group-hover:opacity-100 transition">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-4 py-12 text-center text-gray-500">
                                    <p>Belum ada transaksi</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-4 py-3 border-t border-gray-200">
                    {{ $transaksi->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
