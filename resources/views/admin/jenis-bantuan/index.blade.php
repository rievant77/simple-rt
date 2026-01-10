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

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Jenis</th>
                    <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Keterangan</th>
                    <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($jenisBantuan as $item)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $item->nama }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $item->keterangan ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm text-right space-x-2">
                        <a href="{{ route('jenis-bantuan.edit', $item) }}" class="text-yellow-600 hover:text-yellow-800 font-medium">Edit</a>
                        <form action="{{ route('jenis-bantuan.destroy', $item) }}" method="POST" class="inline"
                              data-confirm-delete="true"
                              data-title="Hapus Jenis Bantuan?"
                              data-text="Semua data bantuan dengan jenis ini tidak akan ikut terhapus, tetapi jenis ini tidak akan muncul lagi di pilihan.">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                        </form>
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
@endsection
