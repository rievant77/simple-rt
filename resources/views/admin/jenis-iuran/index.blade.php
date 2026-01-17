@extends('layouts.admin')

@section('title', 'Manage Jenis Iuran')
@section('header', 'Jenis Iuran')
@section('subheader', 'Kelola daftar jenis iuran warga')

@section('content')
    <div class="mb-6 flex justify-end">
        <a href="{{ route('jenis-iuran.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition shadow-sm">
            <i class="fas fa-plus mr-2"></i> Tambah Jenis
        </a>
    </div>

    <!-- Desktop Table View -->
    <div class="hidden md:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-left border-collapse datatable">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Jenis</th>
                    <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Nominal Standar</th>
                    <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Periode</th>
                    <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Keterangan</th>
                    <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($jenisIuran as $item)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $item->nama }}</td>
                    <td class="px-6 py-4 text-sm font-mono text-gray-700">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-sm text-gray-700">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            {{ ucfirst($item->periode) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $item->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $item->is_active ? 'Aktif' : 'Non-Aktif' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $item->deskripsi ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm text-center">
                        <div class="flex items-center justify-center space-x-1">
                            <a href="{{ route('jenis-iuran.edit', $item) }}" class="p-2 text-yellow-600 hover:text-yellow-700" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('jenis-iuran.destroy', $item) }}" method="POST" class="inline"
                                  data-confirm-delete="true"
                                  data-title="Hapus Jenis Iuran?"
                                  data-text="Jenis Iuran ini akan dihapus permanen.">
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
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500 italic">Belum ada data jenis iuran.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile Card View -->
    <div class="md:hidden space-y-3">
        @forelse($jenisIuran as $item)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <h3 class="font-semibold text-gray-900">{{ $item->nama }}</h3>
                    <p class="text-lg font-mono font-bold text-blue-600 mt-1">Rp {{ number_format($item->nominal, 0, ',', '.') }}</p>
                </div>
                <div class="flex items-center space-x-1">
                    <a href="{{ route('jenis-iuran.edit', $item) }}" class="p-2 text-yellow-600 hover:text-yellow-700" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('jenis-iuran.destroy', $item) }}" method="POST" class="inline"
                          data-confirm-delete="true"
                          data-title="Hapus Jenis Iuran?"
                          data-text="Jenis Iuran ini akan dihapus permanen.">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 text-red-500 hover:text-red-700" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
            <div class="flex flex-wrap gap-2">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                    {{ ucfirst($item->periode) }}
                </span>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $item->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                    {{ $item->is_active ? 'Aktif' : 'Non-Aktif' }}
                </span>
            </div>
            @if($item->deskripsi)
            <p class="mt-2 text-sm text-gray-600">{{ $item->deskripsi }}</p>
            @endif
        </div>
        @empty
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center text-gray-500">
            <i class="fas fa-list text-4xl mb-2 text-gray-300"></i>
            <p class="italic">Belum ada data jenis iuran.</p>
        </div>
        @endforelse
    </div>
@endsection
