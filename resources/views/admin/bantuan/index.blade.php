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

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50">
                    <tr>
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
                    <tr class="hover:bg-gray-50 transition">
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
                            <div class="flex items-center space-x-2">
                                @if(Auth::user()->canManageWarga())
                                <a href="{{ route('bantuan.edit', $item) }}" class="text-yellow-600 hover:text-yellow-900" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('bantuan.destroy', $item) }}" method="POST" class="inline"
                                      data-confirm-delete="true"
                                      data-title="Hapus Data Bantuan?"
                                      data-text="Data distribusi bantuan ini akan dihapus.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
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
@endsection
