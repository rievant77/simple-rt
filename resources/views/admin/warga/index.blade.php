@extends('layouts.admin')

@section('title', 'Data Warga')
@section('header', 'Data Warga')
@section('subheader', 'Kelola data penduduk RT')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Data Warga</span>
@endsection

@section('content')
    <!-- Header Actions -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <!-- Search & Filters -->
        <form method="GET" class="flex flex-col md:flex-row gap-3 flex-1">
            <div class="relative flex-1 max-w-md">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari NIK, Nama, atau No. HP..."
                       class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            </div>
            <select name="status_tinggal" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Status</option>
                <option value="tetap" {{ request('status_tinggal') == 'tetap' ? 'selected' : '' }}>Tetap</option>
                <option value="kontrak" {{ request('status_tinggal') == 'kontrak' ? 'selected' : '' }}>Kontrak</option>
            </select>
            <select name="jenis_kelamin" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Jenis Kelamin</option>
                <option value="L" {{ request('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                <option value="P" {{ request('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                <i class="fas fa-filter mr-1"></i> Filter
            </button>
        </form>

        <!-- Actions -->
        @if(Auth::user()->canManageWarga())
        <div class="flex items-center space-x-2">
            <!-- Import/Export Dropdown -->
            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                    <i class="fas fa-file-excel mr-2 text-green-600"></i>
                    Import/Export
                    <i class="fas fa-chevron-down ml-2 text-xs"></i>
                </button>
                <div x-show="open" @click.away="open = false" x-transition
                     class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-10">
                    <a href="{{ route('warga.export') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                        <i class="fas fa-download mr-2 text-green-600"></i> Export Excel
                    </a>
                    <a href="{{ route('warga.template') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                        <i class="fas fa-file-csv mr-2 text-blue-600"></i> Download Template
                    </a>
                    <hr class="my-1">
                    <button @click="$refs.importModal.showModal(); open = false" class="w-full flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                        <i class="fas fa-upload mr-2 text-orange-600"></i> Import Data
                    </button>
                </div>
            </div>

            <a href="{{ route('warga.create') }}"
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-plus mr-2"></i>
                Tambah Warga
            </a>
        </div>
        @endif
    </div>

    <!-- Import Modal -->
    <dialog x-ref="importModal" class="rounded-xl p-0 backdrop:bg-black/50 max-w-md w-full">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900">Import Data Warga</h3>
                <button onclick="this.closest('dialog').close()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form action="{{ route('warga.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">File Excel/CSV</label>
                    <input type="file" name="file" accept=".xlsx,.xls,.csv" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-gray-500 mt-1">Format: .xlsx, .xls, atau .csv (max 10MB)</p>
                </div>
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-4 text-sm text-blue-800">
                    <i class="fas fa-info-circle mr-1"></i>
                    <a href="{{ route('warga.template') }}" class="underline font-medium">Download template</a> untuk format kolom yang benar.
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="this.closest('dialog').close()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        <i class="fas fa-upload mr-2"></i> Import
                    </button>
                </div>
            </form>
        </div>
    </dialog>

    <!-- Desktop Table View -->
    <div class="hidden md:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <x-th-sort sort="nik" label="NIK" class="w-40" />
                    <x-th-sort sort="nama" label="Nama" />
                    <x-th-sort sort="jenis_kelamin" label="L/P" />
                    <x-th-sort sort="usia" label="Usia" />
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. HP</th>
                    <x-th-sort sort="status_tinggal" label="Status" />
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($warga as $w)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm font-mono text-gray-900">{{ $w->nik }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-{{ $w->jenis_kelamin == 'L' ? 'blue' : 'pink' }}-100 flex items-center justify-center mr-3">
                                <i class="fas fa-{{ $w->jenis_kelamin == 'L' ? 'male' : 'female' }} text-{{ $w->jenis_kelamin == 'L' ? 'blue' : 'pink' }}-600 text-sm"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $w->nama }}</p>
                                <p class="text-xs text-gray-500">{{ $w->hubungan_keluarga }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-600">{{ $w->jenis_kelamin }}</td>
                    <td class="px-4 py-3 text-sm text-gray-600">{{ $w->usia }} th</td>
                    <td class="px-4 py-3 text-sm text-gray-600">{{ $w->no_hp ?? '-' }}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full {{ $w->status_tinggal == 'tetap' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ ucfirst($w->status_tinggal) }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center justify-center space-x-2">
                            <a href="{{ route('warga.show', $w) }}" class="p-2 text-gray-500 hover:text-blue-600" title="Lihat">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if(Auth::user()->canManageWarga())
                            <a href="{{ route('warga.edit', $w) }}" class="p-2 text-gray-500 hover:text-yellow-600" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('warga.destroy', $w) }}" method="POST" class="inline"
                                  data-confirm-delete="true"
                                  data-title="Hapus Warga?"
                                  data-text="Data warga {{ $w->nama }} akan dihapus permanen.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-gray-500 hover:text-red-600" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                        <i class="fas fa-users text-4xl mb-2"></i>
                        <p>Belum ada data warga</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile Card View -->
    <div class="md:hidden space-y-3">
        @forelse($warga as $w)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <div class="flex items-start justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 rounded-full bg-{{ $w->jenis_kelamin == 'L' ? 'blue' : 'pink' }}-100 flex items-center justify-center">
                        <i class="fas fa-{{ $w->jenis_kelamin == 'L' ? 'male' : 'female' }} text-{{ $w->jenis_kelamin == 'L' ? 'blue' : 'pink' }}-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">{{ $w->nama }}</p>
                        <p class="text-sm text-gray-500 font-mono">{{ $w->nik }}</p>
                    </div>
                </div>
                <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full {{ $w->status_tinggal == 'tetap' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                    {{ ucfirst($w->status_tinggal) }}
                </span>
            </div>
            <div class="mt-3 grid grid-cols-3 gap-2 text-sm">
                <div>
                    <p class="text-gray-500">Usia</p>
                    <p class="font-medium">{{ $w->usia }} th</p>
                </div>
                <div>
                    <p class="text-gray-500">Status</p>
                    <p class="font-medium">{{ ucfirst(str_replace('_', ' ', $w->status_kawin)) }}</p>
                </div>
                <div>
                    <p class="text-gray-500">HP</p>
                    <p class="font-medium">{{ $w->no_hp ?? '-' }}</p>
                </div>
            </div>
            <div class="mt-3 pt-3 border-t border-gray-100 flex justify-end space-x-2">
                <a href="{{ route('warga.show', $w) }}" class="px-3 py-1 text-sm bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100">
                    Detail
                </a>
                @if(Auth::user()->canManageWarga())
                <a href="{{ route('warga.edit', $w) }}" class="px-3 py-1 text-sm bg-yellow-50 text-yellow-600 rounded-lg hover:bg-yellow-100">
                    Edit
                </a>
                @endif
            </div>
        </div>
        @empty
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center text-gray-500">
            <i class="fas fa-users text-4xl mb-2"></i>
            <p>Belum ada data warga</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $warga->links() }}
    </div>
@endsection
