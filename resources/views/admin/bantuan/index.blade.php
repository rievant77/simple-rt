@extends('layouts.admin')

@section('title', 'Data Bantuan')
@section('header', 'Data Penerima Bantuan')
@section('subheader', 'Kelola distribusi bantuan sosial')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Bantuan</span>
@endsection

@section('content')
<div x-data="{
    selectedIds: [],
    allIds: @json($bantuan->pluck('id')),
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
    startPress(id) {
        this.isPressing = true;
        this.pressingId = id;
        this.pressProgress = 0;
        this.justSelected = false;
        this.pressStartTime = Date.now();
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
    endPress(id) {
        const elapsed = Date.now() - this.pressStartTime;
        const wasShortTap = elapsed < 400 && this.isPressing;
        this.cancelPress();
    },
    cancelPress() {
        this.isPressing = false;
        this.pressProgress = 0;
        this.pressingId = null;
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
            const response = await fetch('{{ route('bantuan.bulkDestroy') }}', {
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
        <form method="GET" class="flex flex-col md:flex-row gap-3 flex-1">
            <select name="jenis" onchange="this.form.submit()" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">-- Semua Jenis Bantuan --</option>
                @foreach(\App\Models\JenisBantuan::orderBy('nama')->get() as $jb)
                    <option value="{{ $jb->nama }}" {{ request('jenis') == $jb->nama ? 'selected' : '' }}>{{ $jb->nama }}</option>
                @endforeach
            </select>

            <select name="tahun" onchange="this.form.submit()" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">-- Semua Tahun --</option>
                @foreach(range(date('Y'), 2020) as $y)
                    <option value="{{ $y }}" {{ request('tahun') == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
        </form>

        @if(Auth::user()->canManageWarga())
        <div class="flex items-center space-x-2">
            <a href="{{ route('bantuan.export', ['tahun' => request('tahun', date('Y'))]) }}"
               class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                <i class="fas fa-file-excel mr-2"></i>
                Export Excel
            </a>
            <a href="{{ route('bantuan.create') }}"
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-plus mr-2"></i>
                Catat Bantuan
            </a>
        </div>
        @endif
    </div>

    <!-- Desktop Table View -->
    <div class="hidden md:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse datatable">
                <thead class="bg-gray-50">
                    <tr>
                        @if(Auth::user()->canManageWarga())
                        <th class="px-4 py-3 w-12">
                            <input type="checkbox" @click="toggleAll()" :checked="allSelected"
                                   class="form-checkbox h-4 w-4 text-blue-600 rounded border-gray-300">
                        </th>
                        @endif
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Periode Mulai</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Penerima</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Jenis Bantuan</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Nominal / Catatan</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($bantuan as $item)
                    <tr class="hover:bg-gray-50 transition"
                        :class="{ 'bg-blue-50': selectedIds.includes({{ $item->id }}) }">
                        @if(Auth::user()->canManageWarga())
                        <td class="px-4 py-3">
                            <input type="checkbox" :checked="selectedIds.includes({{ $item->id }})"
                                   @click="toggleItem({{ $item->id }})"
                                   class="form-checkbox h-4 w-4 text-blue-600 rounded border-gray-300">
                        </td>
                        @endif
                        <td class="px-4 py-3 text-sm text-gray-600">
                            {{ \Carbon\Carbon::create()->month($item->bulan_mulai)->isoFormat('MMMM') }} {{ $item->tahun_mulai }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center">
                                <div class="mr-3">
                                    <p class="text-sm font-medium text-gray-900">{{ $item->warga->nama ?? 'N/A' }}</p>
                                    <p class="text-xs text-gray-500">NIK: {{ $item->warga->nik ?? '-' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                {{ $item->jenis_label }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900">
                            @if($item->nominal > 0)
                                <div class="font-mono font-medium">Rp {{ number_format($item->nominal, 0, ',', '.') }}</div>
                            @endif
                            <div class="text-xs text-gray-500">{{ $item->catatan }}</div>
                        </td>
                        <td class="px-4 py-3 text-sm">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $item->status == 'aktif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm">
                            <div class="flex items-center justify-center space-x-1">
                                @if(Auth::user()->canManageWarga())
                                <a href="{{ route('bantuan.edit', $item) }}" class="p-2 text-yellow-600 hover:text-yellow-700" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('bantuan.destroy', $item) }}" method="POST" class="inline"
                                      data-confirm-delete="true"
                                      data-title="Hapus Data Bantuan?"
                                      data-text="Data distribusi bantuan ini akan dihapus.">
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
                        <td colspan="{{ Auth::user()->canManageWarga() ? '7' : '6' }}" class="px-4 py-8 text-center text-gray-500">
                            <i class="fas fa-box-open text-3xl mb-3 text-gray-300"></i>
                            <p>Belum ada data distribusi bantuan</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-gray-200">
            {{ $bantuan->links() }}
        </div>
    </div>

    <!-- Mobile Card View -->
    <div class="md:hidden space-y-3" @click.self="clearSelection()">
        @forelse($bantuan as $item)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 relative cursor-pointer select-none"
             @if(Auth::user()->canManageWarga())
             @mousedown.prevent="startPress({{ $item->id }})"
             @mouseup="endPress({{ $item->id }})"
             @mouseleave="cancelPress()"
             @touchstart.prevent="startPress({{ $item->id }})"
             @touchend.prevent="endPress({{ $item->id }})"
             @touchcancel="cancelPress()"
             @endif
             :class="{ 'ring-2 ring-blue-500 bg-blue-50/30': selectedIds.includes({{ $item->id }}) }">

            <!-- Long Press Progress Indicator -->
            @if(Auth::user()->canManageWarga())
            <div x-show="isPressing && pressingId === {{ $item->id }}" x-transition
                 class="absolute top-0 left-0 h-1 bg-blue-500 z-20 transition-all rounded-tl-xl"
                 :style="'width: ' + pressProgress + '%'"></div>

            <!-- Selected Indicator Badge -->
            <div x-show="selectedIds.includes({{ $item->id }})" x-transition
                 class="absolute top-0 right-0 z-10 bg-blue-600 text-white px-3 py-1 rounded-bl-xl shadow-sm">
                <i class="fas fa-check text-xs"></i>
            </div>
            @endif

            <div class="flex items-start justify-between">
                <div>
                    <p class="font-medium text-gray-900">{{ $item->warga->nama ?? 'N/A' }}</p>
                    <p class="text-sm text-gray-500">NIK: {{ $item->warga->nik ?? '-' }}</p>
                </div>
                <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full {{ $item->status == 'aktif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ ucfirst($item->status) }}
                </span>
            </div>
            <div class="mt-3 flex items-center justify-between">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                    {{ $item->jenis_label }}
                </span>
                @if($item->nominal > 0)
                <span class="font-mono font-medium text-gray-900">Rp {{ number_format($item->nominal, 0, ',', '.') }}</span>
                @endif
            </div>
            <p class="mt-2 text-sm text-gray-500">
                {{ \Carbon\Carbon::create()->month($item->bulan_mulai)->isoFormat('MMMM') }} {{ $item->tahun_mulai }}
            </p>
            @if($item->catatan)
            <p class="mt-1 text-sm text-gray-600 line-clamp-2">{{ $item->catatan }}</p>
            @endif
            <div class="mt-3 pt-3 border-t border-gray-100 flex justify-end space-x-2">
                @if(Auth::user()->canManageWarga())
                <a href="{{ route('bantuan.edit', $item) }}" class="px-3 py-1 text-sm bg-yellow-50 text-yellow-600 rounded-lg hover:bg-yellow-100">
                    <i class="fas fa-edit mr-1"></i> Edit
                </a>
                <form action="{{ route('bantuan.destroy', $item) }}" method="POST" class="inline"
                      data-confirm-delete="true" data-title="Hapus?" data-text="Data akan dihapus permanen.">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-1 text-sm bg-red-50 text-red-600 rounded-lg hover:bg-red-100">
                        <i class="fas fa-trash mr-1"></i> Hapus
                    </button>
                </form>
                @endif
            </div>
        </div>
        @empty
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center text-gray-500">
            <i class="fas fa-box-open text-4xl mb-2"></i>
            <p>Belum ada data distribusi bantuan</p>
        </div>
        @endforelse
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
