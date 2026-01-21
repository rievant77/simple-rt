@extends('layouts.admin')

@section('title', 'Arsip Surat')
@section('header', 'Arsip Surat Pengantar')
@section('subheader', 'Riwayat pembuatan surat pengantar RT')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Surat</span>
@endsection

@section('content')
<div x-data="{
    selectedIds: [],
    allIds: @json($surat->pluck('id')),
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
            title: 'Hapus ' + this.selectedIds.length + ' Surat?',
            text: 'Data yang dipilih akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        });
        if (result.isConfirmed) {
            const response = await fetch('{{ route('surat.bulkDestroy') }}', {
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
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <form method="GET" class="flex-1 max-w-md">
            <div class="relative">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari No. Surat atau Nama Warga..."
                       class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            </div>
        </form>

        @if(Auth::user()->canManageSurat())
        <a href="{{ route('surat.create') }}"
           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            <i class="fas fa-plus mr-2"></i>
            Buat Surat Pengantar
        </a>
        @endif
    </div>

    <!-- Type Tabs -->
    <div class="mb-6 border-b border-gray-200">
        <ul class="flex flex-wrap -mb-px text-sm font-medium text-center text-gray-500">
            <li class="mr-2">
                <a href="{{ route('surat.index') }}"
                   class="inline-block p-4 border-b-2 rounded-t-lg {{ !request('tipe') ? 'text-blue-600 border-blue-600 active' : 'border-transparent hover:text-gray-600 hover:border-gray-300' }}">
                   <i class="fas fa-layer-group mr-2"></i>Semua
                </a>
            </li>
            <li class="mr-2">
                <a href="{{ route('surat.index', ['tipe' => 'personal']) }}"
                   class="inline-block p-4 border-b-2 rounded-t-lg {{ request('tipe') == 'personal' ? 'text-blue-600 border-blue-600 active' : 'border-transparent hover:text-gray-600 hover:border-gray-300' }}">
                   <i class="fas fa-user mr-2"></i>Personal
                </a>
            </li>
            <li class="mr-2">
                <a href="{{ route('surat.index', ['tipe' => 'publik']) }}"
                   class="inline-block p-4 border-b-2 rounded-t-lg {{ request('tipe') == 'publik' ? 'text-blue-600 border-blue-600 active' : 'border-transparent hover:text-gray-600 hover:border-gray-300' }}">
                   <i class="fas fa-users mr-2"></i>Publik
                </a>
            </li>
        </ul>
    </div>

    <!-- Surat List -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        @if(Auth::user()->canManageSurat())
                        <th class="px-4 py-3 w-10 no-sort">
                            <input type="checkbox" @click="toggleAll()" :checked="allSelected"
                                   class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        </th>
                        @endif
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">No. Surat</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Warga</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Jenis / Keperluan</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase text-center no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($surat as $s)
                    <tr class="hover:bg-gray-50 transition" :class="{ 'bg-blue-50': selectedIds.includes({{ $s->id }}) }">
                        @if(Auth::user()->canManageSurat())
                        <td class="px-4 py-3">
                            <input type="checkbox" :checked="selectedIds.includes({{ $s->id }})"
                                   @click="toggleItem({{ $s->id }})"
                                   class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        </td>
                        @endif
                        <td class="px-4 py-3 text-sm font-mono text-gray-900 font-medium">
                            {{ $s->nomor_surat }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            {{ $s->tanggal_surat->format('d/m/Y') }}
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-sm font-medium text-gray-900">{{ $s->warga->nama ?? 'Warga Dihapus' }}</p>
                            <p class="text-xs text-gray-500">{{ $s->warga->nik ?? '-' }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-50 text-blue-700 mb-1">
                                {{ $s->jenis_label }}
                            </span>
                            <p class="text-sm text-gray-600 line-clamp-1">{{ $s->keperluan }}</p>
                        </td>
                        <td class="px-4 py-3">
                            @if($s->status == 'approved')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i> Disetujui
                                </span>
                            @elseif($s->status == 'rejected')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <i class="fas fa-times-circle mr-1"></i> Ditolak
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <i class="fas fa-clock mr-1"></i> Menunggu
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center space-x-1">
                                <a href="{{ route('surat.show', $s) }}" class="p-2 text-blue-600 hover:text-blue-700" title="Lihat">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if(Auth::user()->canManageSurat())
                                <form action="{{ route('surat.destroy', $s) }}" method="POST" class="inline"
                                      data-confirm-delete="true"
                                      data-title="Hapus Surat?"
                                      data-text="Surat nomor {{ $s->nomor_surat }} akan dihapus.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-red-500 hover:text-red-700" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center text-gray-500">
                            <i class="far fa-envelope text-4xl mb-3 text-gray-300"></i>
                            <p>Belum ada arsip surat</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    <!-- Pagination -->
    <div class="mt-6">
        {{ $surat->links() }}
    </div>

    <!-- Floating Bulk Action Bar -->
    @if(Auth::user()->canManageSurat())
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
