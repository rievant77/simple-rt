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
<div x-data="{
    selectedIds: [],
    allIds: @json($warga->pluck('id')),
    pressTimer: null,
    isPressing: false,
    pressProgress: 0,
    pressingId: null,
    justSelected: false,
    pressStartTime: 0,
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
            title: 'Hapus ' + this.selectedIds.length + ' Data?',
            text: 'Data yang dipilih akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        });
        if (result.isConfirmed) {
            const response = await fetch('{{ route('warga.bulkDestroy') }}', {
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
        <table class="w-full datatable">
            <thead class="bg-gray-50">
                <tr>
                    @if(Auth::user()->canManageWarga())
                    <th class="px-4 py-3 w-10 no-sort">
                        <input type="checkbox" @click="toggleAll()" :checked="allSelected"
                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    </th>
                    @endif
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase w-40">NIK</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">L/P</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Usia</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. HP</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase no-sort">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($warga as $w)
                <tr class="hover:bg-gray-50" :class="{ 'bg-blue-50': selectedIds.includes({{ $w->id }}) }">
                    @if(Auth::user()->canManageWarga())
                    <td class="px-4 py-3">
                        <input type="checkbox" :checked="selectedIds.includes({{ $w->id }})"
                               @click="toggleItem({{ $w->id }})"
                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    </td>
                    @endif
                    <td class="px-4 py-3 text-sm font-mono text-gray-900">{{ $w->nik }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center">
                            @if($w->foto)
                                <img class="h-8 w-8 rounded-full object-cover mr-3 border border-gray-200"
                                     src="{{ asset('uploads/' . $w->foto) }}"
                                     alt="{{ $w->nama }}"
                                     onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($w->nama) }}&background=random&size=64&bold=true'">
                            @else
                                <img class="h-8 w-8 rounded-full object-cover mr-3 border border-gray-200"
                                     src="https://ui-avatars.com/api/?name={{ urlencode($w->nama) }}&background=random&size=64&bold=true"
                                     alt="{{ $w->nama }}">
                            @endif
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
                        @if($w->status_kependudukan != 'menetap')
                            <div class="mt-1">
                                <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium rounded-full {{ $w->status_kependudukan == 'meninggal' ? 'bg-black text-white' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($w->status_kependudukan) }}
                                </span>
                            </div>
                        @endif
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
    <div class="md:hidden space-y-3" @click.self="clearSelection()">
        @forelse($warga as $w)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 relative cursor-pointer select-none"
             @if(Auth::user()->canManageWarga())
             @mousedown.prevent="startPress({{ $w->id }}, '{{ route('warga.show', $w) }}')"
             @mouseup="endPress({{ $w->id }}, '{{ route('warga.show', $w) }}')"
             @mouseleave="cancelPress()"
             @touchstart.prevent="startPress({{ $w->id }}, '{{ route('warga.show', $w) }}')"
             @touchend.prevent="endPress({{ $w->id }}, '{{ route('warga.show', $w) }}')"
             @touchcancel="cancelPress()"
             @endif
             :class="{ 'ring-2 ring-blue-500 bg-blue-50/30': selectedIds.includes({{ $w->id }}) }">

            <!-- Long Press Progress Indicator -->
            @if(Auth::user()->canManageWarga())
            <div x-show="isPressing && pressingId === {{ $w->id }}" x-transition
                 class="absolute top-0 left-0 h-1 bg-blue-500 z-20 transition-all rounded-tl-xl"
                 :style="'width: ' + pressProgress + '%'"></div>

            <!-- Selected Indicator Badge -->
            <div x-show="selectedIds.includes({{ $w->id }})" x-transition
                 class="absolute top-0 right-0 z-10 bg-blue-600 text-white px-3 py-1 rounded-bl-xl shadow-sm">
                <i class="fas fa-check text-xs"></i>
            </div>
            @endif
            <div class="flex items-start justify-between">
                <div class="flex items-center space-x-3">
                    @if($w->foto)
                        <img class="w-12 h-12 rounded-full object-cover border border-gray-200"
                             src="{{ asset('uploads/' . $w->foto) }}"
                             alt="{{ $w->nama }}"
                             onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($w->nama) }}&background=random&size=128&bold=true'">
                    @else
                        <img class="w-12 h-12 rounded-full object-cover border border-gray-200"
                             src="https://ui-avatars.com/api/?name={{ urlencode($w->nama) }}&background=random&size=128&bold=true"
                             alt="{{ $w->nama }}">
                    @endif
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
