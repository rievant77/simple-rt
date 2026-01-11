@extends('layouts.admin')

@section('title', 'Data Kartu Keluarga')
@section('header', 'Data Kartu Keluarga')
@section('subheader', 'Kelola data Kartu Keluarga RT')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Data KK</span>
@endsection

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
    <!-- Header Actions -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <form method="GET" class="flex flex-col sm:flex-row gap-3 flex-1 flex-wrap">
            <div class="relative flex-1">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari No. KK, Alamat, atau Kepala Keluarga..."
                       class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            </div>

            <select name="sort" onchange="this.form.submit()" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="no_kk" {{ request('sort') == 'no_kk' ? 'selected' : '' }}>Sortir: No. KK</option>
                <option value="alamat" {{ request('sort') == 'alamat' ? 'selected' : '' }}>Sortir: Alamat</option>
                <option value="rt" {{ request('sort') == 'rt' ? 'selected' : '' }}>Sortir: RT</option>
                <option value="rw" {{ request('sort') == 'rw' ? 'selected' : '' }}>Sortir: RW</option>
            </select>

            <select name="order" onchange="this.form.submit()" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="asc" {{ request('order') == 'asc' ? 'selected' : '' }}>A-Z (Naik)</option>
                <option value="desc" {{ request('order') == 'desc' ? 'selected' : '' }}>Z-A (Turun)</option>
            </select>
        </form>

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
                    <a href="{{ route('kk.export') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                        <i class="fas fa-download mr-2 text-green-600"></i> Export Excel
                    </a>
                    <a href="{{ route('kk.template') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                        <i class="fas fa-file-csv mr-2 text-blue-600"></i> Download Template
                    </a>
                    <hr class="my-1">
                    <button @click="$refs.importModal.showModal(); open = false" class="w-full flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                        <i class="fas fa-upload mr-2 text-orange-600"></i> Import Data
                    </button>
                </div>
            </div>

            <a href="{{ route('kk.create') }}"
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-plus mr-2"></i>
                Tambah KK
            </a>
        </div>
        @endif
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
            <form action="{{ route('kk.import') }}" method="POST" enctype="multipart/form-data">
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

    <!-- Bulk Select Toggle for Desktop/Mobile -->
    @if(Auth::user()->canManageWarga())
    <div class="mb-4 flex items-center">
        <label class="inline-flex items-center cursor-pointer">
            <input type="checkbox" @click="toggleAll()" :checked="allSelected" class="form-checkbox h-5 w-5 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
            <span class="ml-2 text-gray-700 font-medium">Pilih Semua Data</span>
        </label>
    </div>
    @endif

    <!-- KK Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($kartuKeluarga as $kk)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition relative" :class="{ 'ring-2 ring-blue-500': selectedIds.includes({{ $kk->id }}) }">
            @if(Auth::user()->canManageWarga())
            <div class="absolute top-3 right-3 z-10">
                <input type="checkbox" :checked="selectedIds.includes({{ $kk->id }})"
                       @click.stop="toggleItem({{ $kk->id }})"
                       class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500 bg-white">
            </div>
            @endif
            <div class="p-4 border-b border-gray-100 bg-gray-50">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-home text-blue-600"></i>
                        </div>
                        <div>
                            <p class="font-mono text-sm font-medium text-gray-900">{{ $kk->no_kk }}</p>
                            <p class="text-xs text-gray-500">RT {{ $kk->rt }} / RW {{ $kk->rw }}</p>
                        </div>
                    </div>
                    <span class="text-sm font-medium text-blue-600">{{ $kk->anggota->count() }} org</span>
                </div>
            </div>

            <div class="p-4">
                <div class="mb-3">
                    <p class="text-xs text-gray-500 uppercase">Kepala Keluarga</p>
                    <p class="font-medium text-gray-900">{{ $kk->kepalaKeluarga->nama ?? 'Belum ada' }}</p>
                </div>
                <div class="mb-3">
                    <p class="text-xs text-gray-500 uppercase">Alamat</p>
                    <p class="text-sm text-gray-600 line-clamp-2">{{ $kk->alamat }}</p>
                </div>
            </div>

            <div class="px-4 py-3 bg-gray-50 border-t border-gray-100 flex justify-between">
                <a href="{{ route('kk.show', $kk) }}" class="text-sm text-blue-600 hover:underline">
                    <i class="fas fa-eye mr-1"></i> Detail
                </a>
                @if(Auth::user()->canManageWarga())
                <div class="flex space-x-3">
                    <a href="{{ route('kk.edit', $kk) }}" class="text-sm text-yellow-600 hover:underline">
                        <i class="fas fa-edit mr-1"></i> Edit
                    </a>
                    <form action="{{ route('kk.destroy', $kk) }}" method="POST" class="inline"
                          data-confirm-delete="true"
                          data-title="Hapus Kartu Keluarga?"
                          data-text="KK No {{ $kk->no_kk }} beserta seluruh anggota keluarga akan dihapus permanen.">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm text-red-600 hover:underline">
                            <i class="fas fa-trash mr-1"></i> Hapus
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center text-gray-500">
            <i class="fas fa-home text-4xl mb-2"></i>
            <p>Belum ada data Kartu Keluarga</p>
        </div>
        @endforelse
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
