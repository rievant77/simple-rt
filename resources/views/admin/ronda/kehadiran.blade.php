@extends('layouts.admin')

@section('title', 'Kehadiran Ronda')
@section('header', 'Kehadiran Ronda')
@section('subheader', $ronda->nama)

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <a href="{{ route('ronda.index') }}" class="hover:text-blue-600">Jadwal Ronda</a>
    <span class="mx-2">/</span>
    <a href="{{ route('ronda.show', $ronda) }}" class="hover:text-blue-600">{{ $ronda->nama }}</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Kehadiran</span>
@endsection

@section('content')
    <!-- Date Navigation -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h3 class="font-semibold text-gray-900">
                    {{ \App\Models\JadwalRonda::labelHariMalam($hariMalam) }}
                </h3>
                <p class="text-sm text-gray-500">{{ $tanggal->isoFormat('dddd, D MMMM Y') }}</p>
            </div>
            <form method="GET" class="flex items-center space-x-2">
                <input type="date" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}"
                    class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- Status Legend -->
    <div class="bg-gray-50 rounded-lg p-4 mb-6">
        <p class="text-sm text-gray-600 mb-2"><strong>Keterangan Status:</strong></p>
        <div class="flex flex-wrap gap-4 text-sm">
            <span class="flex items-center">
                <span class="w-3 h-3 rounded-full bg-green-500 mr-2"></span>
                <strong>Hadir</strong> - Hadir ronda
            </span>
            <span class="flex items-center">
                <span class="w-3 h-3 rounded-full bg-red-500 mr-2"></span>
                <strong>Alpa</strong> - Tidak hadir tanpa keterangan (KENA DENDA)
            </span>
            <span class="flex items-center">
                <span class="w-3 h-3 rounded-full bg-yellow-500 mr-2"></span>
                <strong>Izin</strong> - Ada keperluan (KENA DENDA)
            </span>
            <span class="flex items-center">
                <span class="w-3 h-3 rounded-full bg-blue-500 mr-2"></span>
                <strong>Sakit</strong> - Berhalangan sakit (tidak kena denda)
            </span>
            <span class="flex items-center">
                <span class="w-3 h-3 rounded-full bg-purple-500 mr-2"></span>
                <strong>Pindah</strong> - Pindah jadwal ke hari lain (tidak kena denda)
            </span>
        </div>
    </div>

    @if($anggota->count() > 0)
        <form action="{{ route('ronda.kehadiran.store', $ronda) }}" method="POST">
            @csrf
            <input type="hidden" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}">

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">No</th>
                                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Nama Warga</th>
                                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase text-center">
                                    <span class="text-green-600">Hadir</span>
                                </th>
                                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase text-center">
                                    <span class="text-red-600">Alpa</span>
                                </th>
                                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase text-center">
                                    <span class="text-yellow-600">Izin</span>
                                </th>
                                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase text-center">
                                    <span class="text-blue-600">Sakit</span>
                                </th>
                                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase text-center">
                                    <span class="text-purple-600">Pindah</span>
                                </th>
                                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Pindah Ke</th>
                                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($anggota as $index => $a)
                                @php
                                    $existingKehadiran = $a->kehadiran->first();
                                    $currentStatus = $existingKehadiran?->status ?? 'hadir';
                                @endphp
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm text-gray-600">{{ $index + 1 }}</td>
                                    <td class="px-4 py-3">
                                        <input type="hidden" name="kehadiran[{{ $index }}][anggota_id]" value="{{ $a->id }}">
                                        <div class="font-medium text-gray-900">
                                            {{ $a->warga->nama_alias ?: $a->warga->nama }}
                                        </div>
                                        @if($a->warga->nama_alias)
                                            <div class="text-xs text-gray-500">{{ $a->warga->nama }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <input type="radio" name="kehadiran[{{ $index }}][status]" value="hadir"
                                            {{ $currentStatus === 'hadir' ? 'checked' : '' }}
                                            class="w-4 h-4 text-green-600 border-gray-300 focus:ring-green-500"
                                            onchange="togglePindahDate({{ $index }})">
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <input type="radio" name="kehadiran[{{ $index }}][status]" value="alpa"
                                            {{ $currentStatus === 'alpa' ? 'checked' : '' }}
                                            class="w-4 h-4 text-red-600 border-gray-300 focus:ring-red-500"
                                            onchange="togglePindahDate({{ $index }})">
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <input type="radio" name="kehadiran[{{ $index }}][status]" value="izin"
                                            {{ $currentStatus === 'izin' ? 'checked' : '' }}
                                            class="w-4 h-4 text-yellow-600 border-gray-300 focus:ring-yellow-500"
                                            onchange="togglePindahDate({{ $index }})">
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <input type="radio" name="kehadiran[{{ $index }}][status]" value="sakit"
                                            {{ $currentStatus === 'sakit' ? 'checked' : '' }}
                                            class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500"
                                            onchange="togglePindahDate({{ $index }})">
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <input type="radio" name="kehadiran[{{ $index }}][status]" value="pindah"
                                            {{ $currentStatus === 'pindah' ? 'checked' : '' }}
                                            class="w-4 h-4 text-purple-600 border-gray-300 focus:ring-purple-500"
                                            onchange="togglePindahDate({{ $index }})">
                                    </td>
                                    <td class="px-4 py-3">
                                        <input type="date" name="kehadiran[{{ $index }}][pindah_ke_tanggal]"
                                            id="pindah_date_{{ $index }}"
                                            value="{{ $existingKehadiran?->pindah_ke_tanggal?->format('Y-m-d') }}"
                                            min="{{ now()->addDay()->format('Y-m-d') }}"
                                            class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-purple-500 disabled:bg-gray-100 disabled:cursor-not-allowed"
                                            {{ $currentStatus !== 'pindah' ? 'disabled' : '' }}>
                                        @if($currentStatus === 'pindah' && $existingKehadiran?->status_pengganti)
                                            <span class="text-xs {{ $existingKehadiran->status_pengganti === 'selesai' ? 'text-green-600' : 'text-orange-600' }}">
                                                {{ $existingKehadiran->status_pengganti_label }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <input type="text" name="kehadiran[{{ $index }}][keterangan]"
                                            value="{{ $existingKehadiran?->keterangan }}"
                                            placeholder="Opsional"
                                            class="w-full px-2 py-1 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <a href="{{ route('ronda.show', $ronda) }}" class="text-gray-600 hover:text-gray-800">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-save mr-2"></i>
                    Simpan Kehadiran
                </button>
            </div>
        </form>
    @else
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center">
            <i class="fas fa-users-slash text-4xl text-gray-300 mb-4"></i>
            <p class="text-gray-500">Tidak ada anggota ronda untuk {{ \App\Models\JadwalRonda::labelHariMalam($hariMalam) }}.</p>
            <a href="{{ route('ronda.edit', $ronda) }}" class="inline-block mt-4 text-blue-600 hover:text-blue-800">
                <i class="fas fa-edit mr-1"></i> Edit Jadwal
            </a>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    function togglePindahDate(index) {
        const statusRadios = document.querySelectorAll(`input[name="kehadiran[${index}][status]"]`);
        const dateInput = document.getElementById(`pindah_date_${index}`);

        if (!dateInput) return;

        let selectedStatus = '';
        statusRadios.forEach(radio => {
            if (radio.checked) {
                selectedStatus = radio.value;
            }
        });

        if (selectedStatus === 'pindah') {
            dateInput.disabled = false;
            dateInput.required = true;
        } else {
            dateInput.disabled = true;
            dateInput.required = false;
            dateInput.value = '';
        }
    }
</script>
@endpush
