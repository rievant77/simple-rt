@extends('layouts.admin')

@section('title', 'Manage Jenis Bantuan')
@section('header', 'Jenis Bantuan')
@section('subheader', 'Kelola daftar jenis bantuan yang tersedia')

@section('content')
    <div class="mb-6 flex justify-end">
        <a href="{{ route('jenis-bantuan.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition shadow-sm">
            <i class="fas fa-plus mr-2"></i> Tambah Jenis
        </a>
    </div>

    <!-- Desktop Table View -->
    <div class="hidden md:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-left border-collapse datatable">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Jenis</th>
                    <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Keterangan</th>
                    <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($jenisBantuan as $item)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $item->nama }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $item->keterangan ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm text-center">
                        <div class="flex items-center justify-center space-x-1">
                            <a href="{{ route('jenis-bantuan.edit', $item) }}" class="p-2 text-yellow-600 hover:text-yellow-700" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('jenis-bantuan.destroy', $item) }}" method="POST" class="inline"
                                  data-confirm-delete="true"
                                  data-title="Hapus Jenis Bantuan?"
                                  data-text="Semua data bantuan dengan jenis ini tidak akan ikut terhapus, tetapi jenis ini tidak akan muncul lagi di pilihan.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-red-500 hover:text-red-700" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="px-6 py-8 text-center text-gray-500 italic">Belum ada data jenis bantuan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile Card View -->
    <div class="md:hidden space-y-3">
        @forelse($jenisBantuan as $item)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <h3 class="font-semibold text-gray-900">{{ $item->nama }}</h3>
                    @if($item->keterangan)
                    <p class="mt-1 text-sm text-gray-600">{{ $item->keterangan }}</p>
                    @else
                    <p class="mt-1 text-sm text-gray-400 italic">Tidak ada keterangan</p>
                    @endif
                </div>
                <div class="flex items-center space-x-1 ml-3">
                    <a href="{{ route('jenis-bantuan.edit', $item) }}" class="p-2 text-yellow-600 hover:text-yellow-700" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('jenis-bantuan.destroy', $item) }}" method="POST" class="inline"
                          data-confirm-delete="true"
                          data-title="Hapus Jenis Bantuan?"
                          data-text="Semua data bantuan dengan jenis ini tidak akan ikut terhapus, tetapi jenis ini tidak akan muncul lagi di pilihan.">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 text-red-500 hover:text-red-700" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center text-gray-500">
            <i class="fas fa-box-open text-4xl mb-2 text-gray-300"></i>
            <p class="italic">Belum ada data jenis bantuan.</p>
        </div>
        @endforelse
    </div>
@endsection
