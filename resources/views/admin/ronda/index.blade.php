@extends('layouts.admin')

@section('title', 'Jadwal Ronda')
@section('header', 'Jadwal Ronda')
@section('subheader', 'Kelola jadwal ronda warga')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Jadwal Ronda</span>
@endsection

@section('content')
    <div x-data="{
        isLoading: false,
        search: '{{ request('search') }}',
        status: '{{ request('status') }}',

        init() {
            this.$nextTick(() => {
                document.getElementById('ronda-table-container').addEventListener('click', (e) => {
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
            let targetUrl = new URL(url || '{{ route('ronda.index') }}', window.location.origin);

            if (!url) {
                if (this.search) targetUrl.searchParams.set('search', this.search);
                if (this.status) targetUrl.searchParams.set('status', this.status);
            }

            try {
                const response = await fetch(targetUrl.toString(), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const html = await response.text();
                document.getElementById('ronda-table-container').innerHTML = html;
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
                    <input type="text" x-model="search" @input.debounce.500ms="loadPage()" placeholder="Cari nama jadwal..."
                        class="w-full pl-12 pr-4 py-4 border border-gray-300 rounded-xl text-lg focus:ring-2 focus:ring-blue-500 shadow-sm transition-all">
                    <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400 text-lg"></i>
                    <div x-show="isLoading" style="display: none;" class="absolute right-4 top-1/2 transform -translate-y-1/2">
                        <i class="fas fa-spinner fa-spin text-blue-500"></i>
                    </div>
                </div>

                <select x-model="status" @change="loadPage()"
                    class="px-4 py-4 border border-gray-300 rounded-xl text-base focus:ring-2 focus:ring-blue-500 shadow-sm transition-all">
                    <option value="">Semua Status</option>
                    <option value="active">Aktif</option>
                    <option value="inactive">Tidak Aktif</option>
                </select>
            </div>

            @if (Auth::user()->canManageRonda())
                <a href="{{ route('ronda.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-plus mr-2"></i>
                    Buat Jadwal
                </a>
            @endif
        </div>

        <div id="ronda-table-container" class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden min-h-[300px]">
            @include('admin.ronda.partials.table')
        </div>
    </div>
@endsection
