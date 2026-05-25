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
        isLoading: false,
        search: '{{ request('search') }}',
        status_tinggal: '{{ request('status_tinggal') }}',
        jenis_kelamin: '{{ request('jenis_kelamin') }}',
        perPage: {{ request('per_page', 15) }},
        
        init() {
            this.$nextTick(() => {
                document.getElementById('warga-table-container').addEventListener('click', (e) => {
                    const link = e.target.closest('.pagination a');
                    if (link) {
                        e.preventDefault();
                        this.loadPage(link.href);
                    }
                });
            });
        },

        get allSelected() {
            return this.allIds.length > 0 && this.selectedIds.length === this.allIds.length
        },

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

        async loadPage(url = null) {
            this.isLoading = true;
            let targetUrl = new URL(url || '{{ route('warga.index') }}', window.location.origin);

            if (!url) {
                if (this.search) targetUrl.searchParams.set('search', this.search);
                if (this.status_tinggal) targetUrl.searchParams.set('status_tinggal', this.status_tinggal);
                if (this.jenis_kelamin) targetUrl.searchParams.set('jenis_kelamin', this.jenis_kelamin);
                targetUrl.searchParams.set('per_page', this.perPage);
            }

            try {
                const response = await fetch(targetUrl.toString(), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });

                if (!response.ok) throw new Error('Network response was not ok');

                const html = await response.text();
                document.getElementById('warga-table-container').innerHTML = html;
                if (window.Alpine) {
                    window.Alpine.initTree(document.getElementById('warga-table-container'));
                }

                // Update URL browser
                window.history.pushState({}, '', targetUrl.toString());

                // Update allIds from hidden element in partial
                const idsEl = document.getElementById('page-ids');
                if (idsEl) {
                    this.allIds = JSON.parse(idsEl.dataset.ids);
                }

                // Clear selection because IDs might have changed
                this.selectedIds = [];

            } catch (error) {
                console.error('Error:', error);
                Swal.fire('Error', 'Gagal memuat data.', 'error');
            } finally {
                this.isLoading = false;
            }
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
                    Swal.fire('Berhasil!', data.message, 'success').then(() => this.loadPage());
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
                        <label
                            class="flex items-center px-4 py-3 rounded-xl hover:bg-gray-50 cursor-pointer border border-transparent hover:border-gray-200 transition-colors bg-gray-50/50">
                            <input type="checkbox" @click="toggleAll()" :checked="allSelected"
                                class="w-6 h-6 text-blue-600 rounded-md border-gray-300 focus:ring-blue-500 transition duration-150 ease-in-out">
                            <span class="ml-3 text-base font-semibold text-gray-700 whitespace-nowrap">Pilih Semua</span>
                        </label>
                        <div class="h-auto w-px bg-gray-200 hidden sm:block"></div>
                    @endif

                    <div class="flex flex-col lg:flex-row gap-4 flex-[2] w-full">
                        <div class="relative flex-[2]">
                            <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400 text-lg"></i>
                            <input type="text" x-model="search" @input.debounce.500ms="loadPage()"
                                   placeholder="Cari: nama, nik, atau 'usia 63', 'status tetap'..."
                                   class="w-full pl-12 pr-4 py-4 border border-gray-300 rounded-xl text-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm transition-all">
                            <div x-show="isLoading" style="display: none;" class="absolute right-4 top-1/2 transform -translate-y-1/2">
                                <i class="fas fa-spinner fa-spin text-blue-500"></i>
                            </div>
                        </div>

                        <select x-model="status_tinggal" @change="loadPage()"
                            class="px-4 py-4 border border-gray-300 rounded-xl text-base focus:ring-2 focus:ring-blue-500">
                            <option value="">Semua Status</option>
                            <option value="tetap">Tetap</option>
                            <option value="kontrak">Kontrak</option>
                        </select>

                        <select x-model="jenis_kelamin" @change="loadPage()"
                            class="px-4 py-4 border border-gray-300 rounded-xl text-base focus:ring-2 focus:ring-blue-500">
                            <option value="">Semua L/P</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                </div>

                <!-- Right Side: Actions -->
                <div class="flex items-center gap-3">
                    @if(Auth::user()->canManageWarga())
                        <!-- Import/Export Dropdown -->
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open"
                                class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                                <i class="fas fa-file-excel mr-2 text-green-600"></i>
                                Import/Export
                                <i class="fas fa-chevron-down ml-2 text-xs"></i>
                            </button>
                            <div x-show="open" @click.away="open = false" x-transition
                                class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-50">
                                <a href="{{ route('warga.export') }}" data-loading data-loading-title="Mengekspor Data..." data-loading-message="Menyiapkan file Excel..."
                                    class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                    <i class="fas fa-file-excel mr-2 text-green-600"></i> Export Excel
                                </a>
                                <a href="{{ route('warga.exportPdf') }}" data-loading data-loading-title="Mengekspor PDF..." data-loading-message="Menyiapkan file PDF..."
                                    class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                    <i class="fas fa-file-pdf mr-2 text-red-600"></i> Export PDF
                                </a>
                                <a href="{{ route('warga.template') }}"
                                    class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                    <i class="fas fa-download mr-2 text-blue-600"></i> Download Template
                                </a>
                                <hr class="my-1">
                                <button @click="$refs.importModal.showModal(); open = false"
                                    class="w-full flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                    <i class="fas fa-upload mr-2 text-orange-600"></i> Import Data
                                </button>
                            </div>
                        </div>

                        <a href="{{ route('warga.create') }}"
                            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 shadow-sm transition-all hover:shadow-md">
                            <i class="fas fa-plus mr-2"></i> Tambah Warga
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Search Help Tooltip -->
        <div class="mb-4 text-sm text-gray-500 bg-gray-50 p-3 rounded-lg">
            <i class="fas fa-lightbulb text-yellow-500 mr-1"></i>
            <strong>Tips Pencarian:</strong> Gunakan format seperti <code class="bg-gray-200 px-1 rounded">usia 63</code>,
            <code class="bg-gray-200 px-1 rounded">usia > 50</code>,
            <code class="bg-gray-200 px-1 rounded">jk L</code>,
            <code class="bg-gray-200 px-1 rounded">status tetap</code>,
            <code class="bg-gray-200 px-1 rounded">alamat jl. merdeka</code>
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
                <form action="{{ route('warga.import') }}" method="POST" enctype="multipart/form-data"
                    data-loading data-loading-title="Mengimport Data..." data-loading-message="Memproses file Excel, mohon tunggu...">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">File Excel/CSV</label>
                        <input type="file" name="file" accept=".xlsx,.xls,.csv" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <p class="text-xs text-gray-500 mt-1">Format: .xlsx, .xls, atau .csv (max 10MB)</p>
                    </div>
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-4 text-sm text-blue-800">
                        <i class="fas fa-info-circle mr-1"></i>
                        <a href="{{ route('warga.template') }}" class="underline font-medium">Download template</a> untuk
                        format kolom yang benar.
                    </div>
                    <div class="flex justify-end space-x-2">
                        <button type="button" onclick="this.closest('dialog').close()"
                            class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            <i class="fas fa-upload mr-2"></i> Import
                        </button>
                    </div>
                </form>
            </div>
        </dialog>

        <!-- Data Table (loaded via AJAX) -->
        <div id="warga-table-container" class="relative min-h-[400px]">
            @include('admin.warga.partials.table')
        </div>

        <!-- Floating Bulk Action Bar -->
        @if(Auth::user()->canManageWarga())
            <div x-show="selectedIds.length > 0" x-transition class="fixed bottom-6 left-1/2 transform -translate-x-1/2 z-50">
                <div class="bg-gray-900 text-white px-6 py-3 rounded-xl shadow-2xl flex items-center space-x-4">
                    <span class="text-sm">
                        <span x-text="selectedIds.length" class="font-bold"></span> item dipilih
                    </span>
                    <button @click="bulkDelete()"
                        class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition">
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
