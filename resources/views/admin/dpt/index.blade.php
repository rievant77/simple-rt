@extends('layouts.admin')

@section('title', 'Daftar Pemilih Tetap')
@section('header', 'Daftar Pemilih Tetap (DPT)')
@section('subheader', 'Data warga yang berhak memilih')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">DPT</span>
@endsection

@section('content')
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-blue-500 rounded-xl shadow-lg p-5 text-white">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-blue-100 text-sm font-medium uppercase tracking-wider">Total Pemilih</p>
                    <p class="text-3xl font-bold mt-1">{{ number_format($totalDpt) }}</p>
                </div>
                <div class="bg-blue-400 p-3 rounded-lg bg-opacity-30">
                    <i class="fas fa-vote-yea text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 text-sm text-blue-100">
                <i class="fas fa-info-circle mr-1"></i> Usia ≥ 17 th atau sudah menikah
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm font-medium uppercase">Laki-Laki</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($totalL) }}</p>
                </div>
                <div class="bg-blue-50 text-blue-600 p-3 rounded-lg">
                    <i class="fas fa-mars text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 w-full bg-gray-100 rounded-full h-1.5 dark:bg-gray-700">
                <div class="bg-blue-600 h-1.5 rounded-full" style="width: {{ $totalDpt > 0 ? ($totalL / $totalDpt) * 100 : 0 }}%"></div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm font-medium uppercase">Perempuan</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($totalP) }}</p>
                </div>
                <div class="bg-pink-50 text-pink-600 p-3 rounded-lg">
                    <i class="fas fa-venus text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 w-full bg-gray-100 rounded-full h-1.5 dark:bg-gray-700">
                <div class="bg-pink-600 h-1.5 rounded-full" style="width: {{ $totalDpt > 0 ? ($totalP / $totalDpt) * 100 : 0 }}%"></div>
            </div>
        </div>
    </div>

    <div x-data="{
        isLoading: false,
        search: '{{ request('search') }}',
        jk: '{{ request('jk') }}',

        init() {
            this.$nextTick(() => {
                document.getElementById('dpt-table-container').addEventListener('click', (e) => {
                    const link = e.target.closest('.pagination a');
                    if (link) {
                        e.preventDefault();
                        this.loadPage(link.href);
                    }
                });
            });
        },

        async loadPage(url = null) {
            this.isLoading = true;
            let targetUrl = new URL(url || '{{ route('dpt.index') }}', window.location.origin);

            if (!url) {
                if (this.search) targetUrl.searchParams.set('search', this.search);
                if (this.jk) targetUrl.searchParams.set('jk', this.jk);
            }

            try {
                const response = await fetch(targetUrl.toString(), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const html = await response.text();
                document.getElementById('dpt-table-container').innerHTML = html;
                window.history.pushState({}, '', targetUrl.toString());
            } catch (error) {
                console.error('Error:', error);
                Swal.fire('Error', 'Gagal memuat data.', 'error');
            } finally {
                this.isLoading = false;
            }
        }
    }">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-6 gap-4">
            <div class="flex flex-col lg:flex-row gap-4 flex-1">
                <div class="relative flex-[2]">
                    <input type="text" x-model="search" @input.debounce.500ms="loadPage()"
                           placeholder="Cari Nama / NIK..."
                           class="w-full pl-12 pr-4 py-4 border border-gray-300 rounded-xl text-lg focus:ring-2 focus:ring-blue-500 shadow-sm transition-all">
                    <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400 text-lg"></i>
                    <div x-show="isLoading" style="display: none;" class="absolute right-4 top-1/2 transform -translate-y-1/2">
                        <i class="fas fa-spinner fa-spin text-blue-500"></i>
                    </div>
                </div>

                <select x-model="jk" @change="loadPage()" class="px-4 py-4 border border-gray-300 rounded-xl text-base focus:ring-2 focus:ring-blue-500 shadow-sm transition-all">
                    <option value="">-- Semua Gender --</option>
                    <option value="L">Laki-Laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>

            <div class="flex items-center space-x-2">
                <a href="{{ route('dpt.export') }}" target="_blank"
                   class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                    <i class="fas fa-print mr-2"></i>
                    Print
                </a>
                <a href="{{ route('dpt.export.excel') }}"
                   class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                    <i class="fas fa-file-excel mr-2"></i>
                    Export Excel
                </a>
            </div>
        </div>

        <div id="dpt-table-container" class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden min-h-[300px]">
            @include('admin.dpt.partials.table')
        </div>
    </div>
@endsection
