@extends('layouts.admin')

@section('title', 'Edit Jadwal Ronda')
@section('header', 'Edit Jadwal Ronda')
@section('subheader', $ronda->nama)

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <a href="{{ route('ronda.index') }}" class="hover:text-blue-600">Jadwal Ronda</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Edit</span>
@endsection

@section('content')
    <form action="{{ route('ronda.update', $ronda) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Info Jadwal -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-calendar-alt text-blue-500 mr-2"></i>
                Informasi Jadwal
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="lg:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Jadwal <span class="text-red-500">*</span></label>
                    <input type="text" name="nama" value="{{ old('nama', $ronda->nama) }}" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    @error('nama')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi Pos</label>
                    <input type="text" name="lokasi" value="{{ old('lokasi', $ronda->lokasi) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Periode Mulai <span class="text-red-500">*</span></label>
                    <input type="date" name="periode_mulai" value="{{ old('periode_mulai', $ronda->periode_mulai->format('Y-m-d')) }}" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Periode Selesai</label>
                    <input type="date" name="periode_selesai" value="{{ old('periode_selesai', $ronda->periode_selesai?->format('Y-m-d')) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Waktu</label>
                    <div class="flex items-center space-x-2">
                        <input type="time" name="waktu_mulai" value="{{ old('waktu_mulai', \Carbon\Carbon::parse($ronda->waktu_mulai)->format('H:i')) }}"
                            class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <span class="text-gray-500">-</span>
                        <input type="time" name="waktu_selesai" value="{{ old('waktu_selesai', \Carbon\Carbon::parse($ronda->waktu_selesai)->format('H:i')) }}"
                            class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div class="lg:col-span-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                    <textarea name="keterangan" rows="2"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('keterangan', $ronda->keterangan) }}</textarea>
                </div>

                <div class="flex items-center">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $ronda->is_active) ? 'checked' : '' }}
                            class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">Jadwal Aktif</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Anggota Per Malam -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-users text-green-500 mr-2"></i>
                Anggota Ronda Per Malam
            </h3>
            <p class="text-sm text-gray-500 mb-4">
                Pilih warga untuk setiap malam ronda. Klik <strong>+ Tambah</strong> untuk menambah anggota.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($hariList as $hari)
                    <div class="border border-gray-200 rounded-lg p-4">
                        <h4 class="font-semibold text-gray-800 mb-3 text-center bg-gray-100 py-2 rounded">
                            {{ \App\Models\JadwalRonda::labelHariMalam($hari) }}
                        </h4>
                        <div id="container-{{ $hari }}">
                            @if(isset($existingAnggota[$hari]) && count($existingAnggota[$hari]) > 0)
                                @foreach($existingAnggota[$hari] as $index => $anggota)
                                    <div class="anggota-row flex items-center space-x-2 mb-2">
                                        <span class="text-xs text-gray-500 w-4">{{ $index + 1 }}</span>
                                        <select name="anggota[{{ $hari }}][]" class="select2-warga flex-1">
                                            <option value="">-- Pilih Warga --</option>
                                            @foreach($warga as $w)
                                                <option value="{{ $w->id }}" {{ $anggota->warga_id == $w->id ? 'selected' : '' }}>{{ $w->nama_lengkap }}{{ $w->nama_alias ? " ({$w->nama_alias})" : '' }}</option>
                                            @endforeach
                                        </select>
                                        <button type="button" onclick="removeAnggota(this)" class="text-red-500 hover:text-red-700 p-1">
                                            <i class="fas fa-times text-xs"></i>
                                        </button>
                                    </div>
                                @endforeach
                            @else
                                <div class="anggota-row flex items-center space-x-2 mb-2">
                                    <span class="text-xs text-gray-500 w-4">1</span>
                                    <select name="anggota[{{ $hari }}][]" class="select2-warga flex-1">
                                        <option value="">-- Pilih Warga --</option>
                                        @foreach($warga as $w)
                                            <option value="{{ $w->id }}">{{ $w->nama_lengkap }}{{ $w->nama_alias ? " ({$w->nama_alias})" : '' }}</option>
                                        @endforeach
                                    </select>
                                    <button type="button" onclick="removeAnggota(this)" class="text-red-500 hover:text-red-700 p-1">
                                        <i class="fas fa-times text-xs"></i>
                                    </button>
                                </div>
                            @endif
                        </div>
                        <button type="button" onclick="addAnggota('{{ $hari }}')"
                            class="mt-2 w-full text-sm text-blue-600 hover:text-blue-800 py-1 border border-dashed border-blue-300 rounded hover:bg-blue-50">
                            <i class="fas fa-plus mr-1"></i> Tambah
                        </button>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-end space-x-3">
            <a href="{{ route('ronda.show', $ronda) }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-save mr-2"></i>
                Simpan Perubahan
            </button>
        </div>
    </form>

    @push('scripts')
    <script>
        // Warga options for dynamic selects
        const wargaOptions = @json($warga->map(fn($w) => ['id' => $w->id, 'text' => $w->nama_lengkap . ($w->nama_alias ? " ({$w->nama_alias})" : '')]));

        function initSelect2(element) {
            $(element).select2({
                placeholder: '-- Pilih Warga --',
                allowClear: true,
                width: '100%'
            });
        }

        function addAnggota(hari) {
            const container = document.getElementById('container-' + hari);
            const rows = container.querySelectorAll('.anggota-row');
            const newIndex = rows.length + 1;

            const html = `
                <div class="anggota-row flex items-center space-x-2 mb-2">
                    <span class="text-xs text-gray-500 w-4">${newIndex}</span>
                    <select name="anggota[${hari}][]" class="select2-warga flex-1">
                        <option value="">-- Pilih Warga --</option>
                        ${wargaOptions.map(w => `<option value="${w.id}">${w.text}</option>`).join('')}
                    </select>
                    <button type="button" onclick="removeAnggota(this)" class="text-red-500 hover:text-red-700 p-1">
                        <i class="fas fa-times text-xs"></i>
                    </button>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);

            // Initialize Select2 on the new select
            const newSelect = container.querySelector('.anggota-row:last-child .select2-warga');
            initSelect2(newSelect);
        }

        function removeAnggota(button) {
            const container = button.closest('[id^="container-"]');
            const rows = container.querySelectorAll('.anggota-row');

            if (rows.length > 1) {
                // Destroy Select2 before removing
                const select = button.closest('.anggota-row').querySelector('.select2-warga');
                if ($(select).data('select2')) {
                    $(select).select2('destroy');
                }
                button.closest('.anggota-row').remove();
                updateRowNumbers(container);
            }
        }

        function updateRowNumbers(container) {
            const rows = container.querySelectorAll('.anggota-row');
            rows.forEach((row, index) => {
                row.querySelector('span').textContent = index + 1;
            });
        }

        // Initialize Select2 on page load
        $(document).ready(function() {
            $('.select2-warga').each(function() {
                initSelect2(this);
            });
        });
    </script>
    @endpush
@endsection

