@extends('layouts.admin')

@section('title', 'Data Kartu Keluarga')
@section('header', 'Data Kartu Keluarga')
@section('subheader', 'Kelola data Kartu Keluarga RT')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Data KK</span>
@endsection

@php
    $currentSort = request('sort', 'kepala_keluarga');
    $currentOrder = request('order', 'asc');

    function kkSortUrl($field) {
        $params = request()->all();
        $params['sort'] = $field;
        $params['order'] = (request('sort', 'kepala_keluarga') === $field && request('order', 'asc') === 'asc') ? 'desc' : 'asc';
        return request()->url() . '?' . http_build_query($params);
    }

    function kkSortIcon($field) {
        $currentSort = request('sort', 'kepala_keluarga');
        $currentOrder = request('order', 'asc');

        if ($currentSort !== $field) {
            return '<i class="fas fa-sort text-gray-300 ml-1"></i>';
        }

        return $currentOrder === 'asc'
            ? '<i class="fas fa-sort-up text-blue-600 ml-1"></i>'
            : '<i class="fas fa-sort-down text-blue-600 ml-1"></i>';
    }
@endphp

@section('content')
<div x-data="{
    selectedIds: [],
    allIds: @json($kartuKeluarga->pluck('id')),
    get allSelected() { return this.allIds.length > 0 && this.selectedIds.length === this.allIds.length },
    toggleAll() {
        if (this.allSelected) {
            this.selectedIds = [];
        } else {
            this.selectedIds = [...this.allIds];
        }
    },
    toggleItem(id) {
        if (this.selectedIds.includes(id)) {
            this.selectedIds = this.selectedIds.filter(i => i !== id);
        } else {
            this.selectedIds.push(id);
        }
    },
    async bulkDelete() {
        if (this.selectedIds.length === 0) return;
        const result = await Swal.fire({
            title: 'Hapus ' + this.selectedIds.length + ' Data KK?',
            text: 'Data yang dipilih akan dihapus permanen beserta data anggotanya.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        });
        if (result.isConfirmed) {
            const response = await fetch('{{ route('kk.bulkDestroy') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ ids: this.selectedIds })
            });
            const data = await response.json();
            if (data.success) {
                Swal.fire('Berhasil!', data.message, 'success').then(() => location.reload());
            }
        }
    }
}">
    <!-- Toolbar -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6 relative z-10">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <!-- Left Side: Select All & Search -->
            <div class="flex flex-col sm:flex-row gap-4 flex-1">
                @if(Auth::user()->canManageWarga())
                <label class="flex items-center p-2 rounded-lg hover:bg-gray-50 cursor-pointer border border-transparent hover:border-gray-200 transition-colors">
                    <input type="checkbox" @click="toggleAll()" :checked="allSelected"
                           class="w-5 h-5 text-blue-600 rounded border-gray-300 focus:ring-blue-500 transition duration-150 ease-in-out">
                    <span class="ml-3 text-sm font-medium text-gray-700">Pilih Semua</span>
                </label>
                <div class="h-auto w-px bg-gray-200 hidden sm:block"></div>
                @endif

                <form method="GET" class="relative flex-1">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari: no kk, alamat, atau 'anggota 3', 'rt 01'..."
                           class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </form>
            </div>

            <!-- Right Side: Actions -->
            <div class="flex items-center gap-3">
                @if(Auth::user()->canManageWarga())
                <!-- Import/Export Dropdown -->
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                        <i class="fas fa-file-excel mr-2 text-green-600"></i>
                        Import/Export
                        <i class="fas fa-chevron-down ml-2 text-xs"></i>
                    </button>
                    <div x-show="open" @click.away="open = false" x-transition
                         class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-50">
                        <a href="{{ route('kk.export') }}" data-loading data-loading-title="Mengekspor Data..." data-loading-message="Menyiapkan file Excel..." class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                            <i class="fas fa-file-excel mr-2 text-green-600"></i> Export Excel
                        </a>
                        <a href="{{ route('kk.exportPdf') }}" data-loading data-loading-title="Mengekspor PDF..." data-loading-message="Menyiapkan file PDF..." class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                            <i class="fas fa-file-pdf mr-2 text-red-600"></i> Export PDF
                        </a>
                        <a href="{{ route('kk.template') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                            <i class="fas fa-download mr-2 text-blue-600"></i> Download Template
                        </a>
                        <hr class="my-1">
                        <button @click="$refs.importModal.showModal(); open = false" class="w-full flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                            <i class="fas fa-upload mr-2 text-orange-600"></i> Import Data
                        </button>
                    </div>
                </div>

                <a href="{{ route('kk.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 shadow-sm transition-all hover:shadow-md">
                    <i class="fas fa-plus mr-2"></i> Tambah KK
                </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Search Help Tooltip -->
    <div class="mb-4 text-sm text-gray-500 bg-gray-50 p-3 rounded-lg">
        <i class="fas fa-lightbulb text-yellow-500 mr-1"></i>
        <strong>Tips Pencarian:</strong> Gunakan format seperti <code class="bg-gray-200 px-1 rounded">anggota 3</code>,
        <code class="bg-gray-200 px-1 rounded">anggota > 2</code>,
        <code class="bg-gray-200 px-1 rounded">rt 01</code>,
        <code class="bg-gray-200 px-1 rounded">kepala john</code>,
        <code class="bg-gray-200 px-1 rounded">alamat jl. merdeka</code>
    </div>

    <!-- Import Modal -->
    <dialog x-ref="importModal" class="rounded-xl p-0 backdrop:bg-black/50 max-w-md w-full">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900">Import Data KK</h3>
                <button onclick="this.closest('dialog').close()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form action="{{ route('kk.import') }}" method="POST" enctype="multipart/form-data"
                data-loading data-loading-title="Mengimport Data..." data-loading-message="Memproses file Excel, mohon tunggu...">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">File Excel/CSV</label>
                    <input type="file" name="file" accept=".xlsx,.xls,.csv" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-4 text-sm text-blue-800">
                    <i class="fas fa-info-circle mr-1"></i>
                    <a href="{{ route('kk.template') }}" class="underline font-medium">Download template</a> untuk format kolom yang benar.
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

    <!-- Per Page Selector & Table -->
    <div class="flex items-center justify-between mb-4">
        <x-per-page-selector />
        <div class="text-sm text-gray-500">
            Total: {{ $kartuKeluarga->total() }} data
        </div>
    </div>

    <!-- Table View -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-x-auto">
        <table class="w-full min-w-[800px]">
            <thead class="bg-gray-50">
                <tr>
                    @if(Auth::user()->canManageWarga())
                    <th class="px-4 py-3 w-10 no-sort">
                        <input type="checkbox" @click="toggleAll()" :checked="allSelected"
                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    </th>
                    @endif
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase w-44">
                        <a href="{{ kkSortUrl('no_kk') }}" class="flex items-center hover:text-blue-600">
                            No. KK {!! kkSortIcon('no_kk') !!}
                        </a>
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                        <a href="{{ kkSortUrl('kepala_keluarga') }}" class="flex items-center hover:text-blue-600">
                            Kepala Keluarga {!! kkSortIcon('kepala_keluarga') !!}
                        </a>
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                        <a href="{{ kkSortUrl('alamat') }}" class="flex items-center hover:text-blue-600">
                            Alamat {!! kkSortIcon('alamat') !!}
                        </a>
                    </th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase w-24">
                        <a href="{{ kkSortUrl('rt') }}" class="flex items-center justify-center hover:text-blue-600">
                            RT/RW {!! kkSortIcon('rt') !!}
                        </a>
                    </th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase w-28">Anggota</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase no-sort w-32">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($kartuKeluarga as $kk)
                <tr class="hover:bg-gray-50 cursor-pointer"
                    @if(Auth::user()->canManageWarga())
                    @dblclick="toggleItem({{ $kk->id }})"
                    @endif
                    :class="{ 'bg-blue-50': selectedIds.includes({{ $kk->id }}) }">
                    @if(Auth::user()->canManageWarga())
                    <td class="px-4 py-3">
                        <input type="checkbox" :checked="selectedIds.includes({{ $kk->id }})"
                               @click.stop="toggleItem({{ $kk->id }})"
                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    </td>
                    @endif
                    <td class="px-4 py-3">
                        <p class="text-sm font-mono font-medium text-gray-900">{{ $kk->no_kk }}</p>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center text-blue-600 mr-3">
                                <i class="fas fa-home text-sm"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $kk->kepalaKeluarga->nama ?? 'Belum ada' }}</p>
                                @if($kk->kepalaKeluarga)
                                <p class="text-xs text-gray-500">{{ $kk->kepalaKeluarga->no_hp ?? '-' }}</p>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <p class="text-sm text-gray-600 line-clamp-2">{{ $kk->alamat }}</p>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800">
                            {{ $kk->rt }}/{{ $kk->rw }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <span class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                            <i class="fas fa-users mr-1 text-[10px]"></i>
                            {{ $kk->anggota->count() }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center justify-center space-x-2">
                            <a href="{{ route('kk.show', $kk) }}" class="p-2 text-gray-500 hover:text-blue-600" title="Lihat">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if(Auth::user()->canManageWarga())
                            <a href="{{ route('kk.edit', $kk) }}" class="p-2 text-gray-500 hover:text-yellow-600" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('kk.destroy', $kk) }}" method="POST" class="inline"
                                  data-confirm-delete="true"
                                  data-title="Hapus Kartu Keluarga?"
                                  data-text="KK No {{ $kk->no_kk }} beserta seluruh anggota keluarga akan dihapus permanen.">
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
                    <td colspan="{{ Auth::user()->canManageWarga() ? 7 : 6 }}" class="px-4 py-8 text-center text-gray-500">
                        <i class="fas fa-folder-open text-4xl mb-2"></i>
                        <p>Belum ada data Kartu Keluarga</p>
                        @if(Auth::user()->canManageWarga())
                        <a href="{{ route('kk.create') }}" class="inline-flex items-center px-4 py-2 mt-4 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition shadow-sm">
                            <i class="fas fa-plus mr-2"></i> Tambah KK Baru
                        </a>
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $kartuKeluarga->links() }}
    </div>

    <!-- Floating Bulk Action Bar -->
    @if(Auth::user()->canManageWarga())
    <div x-show="selectedIds.length > 0" x-transition
         class="fixed bottom-6 left-1/2 transform -translate-x-1/2 z-50">
        <div class="bg-gray-900 text-white px-6 py-3 rounded-xl shadow-2xl flex items-center space-x-4">
            <span class="text-sm">
                <span x-text="selectedIds.length" class="font-bold"></span> item dipilih
            </span>
            <button @click="bulkDelete()" class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition">
                <i class="fas fa-trash mr-2"></i> Hapus
            </button>
            <button @click="selectedIds = []" class="p-2 text-gray-400 hover:text-white transition">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
    @endif
</div>
@endsection
