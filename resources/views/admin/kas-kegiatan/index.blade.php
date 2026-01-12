@extends('layouts.admin')

@section('title', 'Kas Kegiatan')
@section('header', 'Kas Kegiatan')
@section('subheader', 'Kelola dana kegiatan khusus (17an, Maulid, dll)')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Kas Kegiatan</span>
@endsection

@section('content')
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <p class="text-gray-600">
            Kelola anggaran terpisah untuk acara atau kepanitiaan tertentu agar tidak tercampur dengan Kas Umum RT.
        </p>

        @if(Auth::user()->canManageKeuangan())
        <a href="{{ route('kas-kegiatan.create') }}"
           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            <i class="fas fa-plus mr-2"></i>
            Buat Kegiatan Baru
        </a>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($kegiatan as $k)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition flex flex-col h-full">
            <div class="p-5 border-b border-gray-100 flex-1">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="text-lg font-bold text-gray-900 line-clamp-2">{{ $k->nama }}</h3>
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $k->status == 'aktif' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ ucfirst($k->status) }}
                    </span>
                </div>
                <p class="text-sm text-gray-500 mb-4 line-clamp-2">{{ $k->deskripsi ?? 'Tidak ada deskripsi' }}</p>

                <div class="space-y-2 text-sm">
                    <div class="flex justify-between text-gray-600">
                        <span><i class="fas fa-calendar-alt mr-2 text-blue-400"></i> Periode</span>
                        <span>{{ $k->tanggal_mulai->format('M Y') }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span><i class="fas fa-wallet mr-2 text-blue-400"></i> Saldo Saat Ini</span>
                        <span class="font-bold text-blue-600">Rp {{ number_format($k->saldo, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span><i class="fas fa-exchange-alt mr-2 text-blue-400"></i> Transaksi</span>
                        <span>{{ $k->transaksi_count }} items</span>
                    </div>
                </div>
            </div>

            <div class="px-5 py-4 bg-gray-50 border-t border-gray-100 flex justify-between items-center">
                <a href="{{ route('kas-kegiatan.show', $k) }}" class="text-blue-600 font-medium hover:text-blue-800 text-sm">
                    Buka Kas Kegiatan &rarr;
                </a>

                @if(Auth::user()->canManageKeuangan())
                <div class="flex items-center space-x-1">
                    <a href="{{ route('kas-kegiatan.edit', $k) }}" class="p-2 text-yellow-600 hover:text-yellow-700" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('kas-kegiatan.destroy', $k) }}" method="POST" class="inline"
                          data-confirm-delete="true"
                          data-title="Hapus Kegiatan?"
                          data-text="Kegiatan '{{ $k->nama_kegiatan }}' dan seluruh transaksinya akan dihapus.">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 text-red-500 hover:text-red-700" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
        @empty
        <div class="col-span-full border-2 border-dashed border-gray-300 rounded-xl p-12 text-center text-gray-400">
            <i class="fas fa-clipboard-list text-5xl mb-4 text-gray-300"></i>
            <p class="text-lg font-medium text-gray-500">Belum ada kegiatan</p>
            <p class="text-sm mb-4">Buat kegiatan baru untuk mulai mencatat keuangan acara.</p>
            @if(Auth::user()->canManageKeuangan())
            <a href="{{ route('kas-kegiatan.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200">
                <i class="fas fa-plus mr-2"></i> Buat Kegiatan
            </a>
            @endif
        </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $kegiatan->links() }}
    </div>
@endsection
