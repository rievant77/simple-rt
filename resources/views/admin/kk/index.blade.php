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
    pressTimer: null,
    isPressing: false,
    pressProgress: 0,
    pressingId: null,
    justSelected: false,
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
    startPress(id, detailUrl) {
        this.isPressing = true;
        this.pressingId = id;
        this.pressProgress = 0;
        this.justSelected = false;
        this.pressStartTime = Date.now();
        this.currentDetailUrl = detailUrl;
        const animate = () => {
            if (!this.isPressing) return;
            const elapsed = Date.now() - this.pressStartTime;
            this.pressProgress = Math.min((elapsed / 400) * 100, 100);
            if (elapsed >= 400) {
                this.toggleItem(id);
                this.justSelected = true;
                this.cancelPress();
            } else {
                requestAnimationFrame(animate);
            }
        };
        requestAnimationFrame(animate);
    },
    endPress(id, detailUrl) {
        const elapsed = Date.now() - this.pressStartTime;
        const wasShortTap = elapsed < 400 && this.isPressing;
        this.cancelPress();

        // If it was a short tap, handle as click
        if (wasShortTap) {
            this.handleClick(id, detailUrl);
        }
    },
    cancelPress() {
        this.isPressing = false;
        this.pressProgress = 0;
        this.pressingId = null;
    },
    handleClick(id, detailUrl) {
        // Skip if just selected via long press
        if (this.justSelected) {
            this.justSelected = false;
            return;
        }
        // If this item is already selected, deselect it
        if (this.selectedIds.includes(id)) {
            this.selectedIds = this.selectedIds.filter(i => i !== id);
        }
        // If there are other selected items, add this to selection
        else if (this.selectedIds.length > 0) {
            this.selectedIds.push(id);
        }
        // No selection mode - go to detail
        else {
            window.location.href = detailUrl;
        }
    },
    clearSelection() {
        this.selectedIds = [];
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
    <!-- Toolbar (Unified Search, Sort, Select All) -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6 sticky top-0 z-40" @click.self="clearSelection()">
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

                <div class="relative flex-1">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari No. KK, Alamat..."
                           class="w-full pl-10 pr-4 py-2 border-none bg-gray-50 rounded-lg text-sm focus:ring-0 focus:bg-white transition-colors"
                           onkeydown="if(event.key === 'Enter') this.form.submit()">
                </div>
            </div>

            <!-- Right Side: Actions & Filters -->
            <div class="flex items-center gap-3">
                <select name="sort" onchange="this.form.submit()" class="pl-3 pr-8 py-2 text-sm border-none bg-gray-50 rounded-lg focus:ring-0 cursor-pointer hover:bg-gray-100 transition-colors">
                    <option value="no_kk" {{ request('sort') == 'no_kk' ? 'selected' : '' }}>No. KK</option>
                    <option value="alamat" {{ request('sort') == 'alamat' ? 'selected' : '' }}>Alamat</option>
                    <option value="rt" {{ request('sort') == 'rt' ? 'selected' : '' }}>RT</option>
                    <option value="rw" {{ request('sort') == 'rw' ? 'selected' : '' }}>RW</option>
                </select>

                @if(Auth::user()->canManageWarga())
                <div class="h-8 w-px bg-gray-200"></div>

                <!-- Import/Export -->
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-colors" title="Import/Export">
                        <i class="fas fa-ellipsis-v"></i>
                    </button>
                    <div x-show="open" @click.away="open = false" x-transition
                         class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-1 z-50">
                        <a href="{{ route('kk.export') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                            <i class="fas fa-file-excel mr-3 text-green-600"></i> Export Excel
                        </a>
                        <button @click="$refs.importModal.showModal(); open = false" class="w-full flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                            <i class="fas fa-upload mr-3 text-blue-600"></i> Import Data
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

    <!-- Removed old bulk select toggle since it's now in the toolbar -->

    <!-- KK Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" @click.self="clearSelection()">
        @forelse($kartuKeluarga as $kk)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition relative cursor-pointer select-none"
             @if(Auth::user()->canManageWarga())
             @mousedown.prevent="startPress({{ $kk->id }}, '{{ route('kk.show', $kk) }}')"
             @mouseup="endPress({{ $kk->id }}, '{{ route('kk.show', $kk) }}')"
             @mouseleave="cancelPress()"
             @touchstart.prevent="startPress({{ $kk->id }}, '{{ route('kk.show', $kk) }}')"
             @touchend.prevent="endPress({{ $kk->id }}, '{{ route('kk.show', $kk) }}')"
             @touchcancel="cancelPress()"
             @else
             @click="window.location.href='{{ route('kk.show', $kk) }}'"
             @endif
             :class="{ 'ring-2 ring-blue-500 bg-blue-50/30': selectedIds.includes({{ $kk->id }}) }">

            <!-- Long Press Progress Indicator -->
            @if(Auth::user()->canManageWarga())
            <div x-show="isPressing && pressingId === {{ $kk->id }}" x-transition
                 class="absolute top-0 left-0 h-1 bg-blue-500 z-20 transition-all"
                 :style="'width: ' + pressProgress + '%'"></div>
            @endif

            <!-- Selected Indicator Badge -->
            <div x-show="selectedIds.includes({{ $kk->id }})" x-transition
                 class="absolute top-0 right-0 z-10 bg-blue-600 text-white px-3 py-1 rounded-bl-xl shadow-sm">
                <i class="fas fa-check text-xs"></i>
            </div>

            <div class="p-4 border-b border-gray-100" :class="{ 'bg-blue-50/50': selectedIds.includes({{ $kk->id }}), 'bg-gray-50': !selectedIds.includes({{ $kk->id }}) }">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center transition-colors"
                             :class="{ 'bg-blue-200 text-blue-700': selectedIds.includes({{ $kk->id }}), 'bg-blue-100 text-blue-600': !selectedIds.includes({{ $kk->id }}) }">
                            <i class="fas fa-home"></i>
                        </div>
                        <div>
                            <p class="font-mono text-sm font-medium text-gray-900">{{ $kk->no_kk }}</p>
                            <p class="text-xs text-gray-500">RT {{ $kk->rt }} / RW {{ $kk->rw }}</p>
                        </div>
                    </div>
                    <span class="text-xs font-semibold px-2 py-1 rounded-full bg-white border border-gray-200 text-gray-600">
                        {{ $kk->anggota->count() }} Anggota
                    </span>
                </div>
            </div>

            <div class="p-4">
                <div class="mb-3">
                    <p class="text-[10px] font-bold tracking-wider text-gray-400 uppercase mb-1">Kepala Keluarga</p>
                    <p class="font-medium text-gray-900 text-sm">{{ $kk->kepalaKeluarga->nama ?? 'Belum ada' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold tracking-wider text-gray-400 uppercase mb-1">Alamat</p>
                    <p class="text-sm text-gray-600 line-clamp-2 leading-relaxed">{{ $kk->alamat }}</p>
                </div>
            </div>

            <div class="px-4 py-3 border-t border-gray-100 flex justify-between items-center bg-white/50">
                <a href="{{ route('kk.show', $kk) }}" @click.stop class="text-sm font-medium text-blue-600 hover:text-blue-700 transition flex items-center gap-1 group">
                    <i class="fas fa-eye"></i>
                    <span>Detail</span>
                    <i class="fas fa-arrow-right text-xs transform group-hover:translate-x-1 transition"></i>
                </a>
                @if(Auth::user()->canManageWarga())
                <div class="flex items-center space-x-1">
                    <a href="{{ route('kk.edit', $kk) }}" @click.stop class="p-2 text-yellow-600 hover:text-yellow-700" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('kk.destroy', $kk) }}" method="POST" class="inline"
                          data-confirm-delete="true"
                          data-title="Hapus Kartu Keluarga?"
                          data-text="KK No {{ $kk->no_kk }} beserta seluruh anggota keluarga akan dihapus permanen.">
                        @csrf
                        @method('DELETE')
                        <button type="submit" @click.stop class="p-2 text-red-500 hover:text-red-700" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
        @empty
        <div class="col-span-full">
            <div class="text-center py-12 bg-white rounded-xl border-2 border-dashed border-gray-300">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400">
                    <i class="fas fa-folder-open text-2xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900">Belum ada data KK</h3>
                <p class="text-gray-500 mt-1 max-w-sm mx-auto">Mulai dengan menambahkan data Kartu Keluarga baru atau import dari Excel.</p>
                @if(Auth::user()->canManageWarga())
                <a href="{{ route('kk.create') }}" class="inline-flex items-center px-4 py-2 mt-4 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition shadow-sm">
                    <i class="fas fa-plus mr-2"></i> Tambah KK Baru
                </a>
                @endif
            </div>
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
