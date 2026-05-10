@extends('layouts.admin')

@section('title', 'Input Iuran')
@section('header', 'Input Pembayaran Iuran')
@section('subheader', 'Catat pembayaran iuran baru')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <a href="{{ route('iuran.index') }}" class="hover:text-blue-600">Iuran</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Input</span>
@endsection

@section('content')
    <form action="{{ route('iuran.store') }}" method="POST" class="max-w-4xl">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Form Input -->
            <div class="md:col-span-2 space-y-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-money-bill-wave text-green-500 mr-2"></i>
                        Data Pembayaran
                    </h3>

                    <div class="space-y-4">
                        <!-- Pilih Warga/KK -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Warga / KK <span class="text-red-500">*</span></label>
                            <select name="kartu_keluarga_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 select2">
                                <option value="">-- Pilih KK --</option>
                                @foreach($kartuKeluarga as $kk)
                                    <option value="{{ $kk->id }}" {{ (old('kartu_keluarga_id') == $kk->id || $selectedKK == $kk->id) ? 'selected' : '' }}>
                                        {{ $kk->no_kk }} - {{ $kk->kepalaKeluarga->nama ?? 'No Head' }} ({{ $kk->alamat }})
                                    </option>
                                @endforeach
                            </select>
                            @error('kartu_keluarga_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <!-- Periode -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div id="bulan_wrapper">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Bulan <span class="text-red-500">*</span></label>
                                <select name="bulan" id="bulan" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    @foreach(range(1, 12) as $m)
                                        <option value="{{ $m }}" {{ old('bulan', date('n')) == $m ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div id="tahun_wrapper">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tahun <span class="text-red-500">*</span></label>
                                <select name="tahun" id="tahun" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    @foreach(range(date('Y'), date('Y')-1) as $y)
                                        <option value="{{ $y }}" {{ old('tahun', date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <!-- Target Tanggal (For Daily) -->
                            <div id="tanggal_target_wrapper" class="md:col-span-2" style="display: none;">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Target Tanggal <span class="text-red-500">*</span></label>
                                <input type="date" name="tanggal" id="tanggal_target" value="{{ old('tanggal', date('Y-m-d')) }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>

                        <!-- Jenis Iuran -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Iuran <span class="text-red-500">*</span></label>
                            <select name="jenis_iuran_id" id="jenis_iuran" required onchange="updateFormJenisIuran()"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="">-- Pilih Jenis --</option>
                                @foreach($jenisIuran as $jenis)
                                    <option value="{{ $jenis->id }}"
                                            data-nominal="{{ $jenis->nominal }}"
                                            data-periode="{{ $jenis->periode }}"
                                            {{ old('jenis_iuran_id') == $jenis->id ? 'selected' : '' }}>
                                        {{ $jenis->nama }} ({{ ucfirst($jenis->periode) }}: Rp {{ number_format($jenis->nominal, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Minggu Ke (Hidden by default) -->
                        <div id="minggu_wrapper" style="display: none;">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Minggu Ke- <span class="text-red-500">*</span></label>
                            <select name="minggu" id="minggu" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="0">-- Pilih Minggu --</option>
                                @foreach(range(1, 5) as $w)
                                    <option value="{{ $w }}" {{ old('minggu') == $w ? 'selected' : '' }}>Minggu ke-{{ $w }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Nominal & Status -->
                        <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nominal (Rp) <span class="text-red-500">*</span></label>
                            <input type="text" name="nominal" id="nominal" value="{{ old('nominal') }}" required inputmode="numeric"
                                   class="currency-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Status Pembayaran <span class="text-red-500">*</span></label>
                                <select name="status" id="status" required onchange="toggleTanggalBayar()"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    <option value="lunas" {{ old('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                                    <option value="belum_bayar" {{ old('status') == 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
                                </select>
                            </div>
                        </div>

                        <!-- Tanggal Bayar -->
                        <div id="tanggal_bayar_wrapper">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Bayar</label>
                            <input type="date" name="tanggal_bayar" value="{{ old('tanggal_bayar', date('Y-m-d')) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <p class="text-xs text-gray-500 mt-1">Biarkan kosong untuk menggunakan tanggal hari ini.</p>
                        </div>

                        <!-- Catatan -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Catatan (Opsional)</label>
                            <textarea name="catatan" rows="2"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                      placeholder="Keterangan tambahan...">{{ old('catatan') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end space-x-3">
                    <a href="{{ route('iuran.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-save mr-2"></i>
                        Simpan Iuran
                    </button>
                </div>
            </div>

            <!-- Info Sidebar -->
            <div class="md:col-span-1">
                <div class="bg-blue-50 rounded-xl p-6 border border-blue-100">
                    <h4 class="font-semibold text-blue-800 mb-3"><i class="fas fa-info-circle mr-2"></i> Informasi</h4>
                    <p class="text-sm text-blue-700 mb-4">
                        Pastikan data yang diinput sudah benar. Iuran yang statusnya 'Lunas' akan otomatis tercatat di Buku Kas.
                    </p>
                    <hr class="border-blue-200 my-4">
                    <h4 class="font-semibold text-blue-800 mb-3">Jenis Iuran</h4>
                    <ul class="text-sm text-blue-700 space-y-2">
                        @foreach($jenisIuran as $j)
                            <li class="flex justify-between">
                                <span>{{ $j->nama }}</span>
                                <span class="font-medium">Rp {{ number_format($j->nominal, 0, ',', '.') }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </form>

    <script>
        function updateFormJenisIuran() {
            const select = document.getElementById('jenis_iuran');
            const nominalInput = document.getElementById('nominal');
            const mingguWrapper = document.getElementById('minggu_wrapper');
            const mingguInput = document.getElementById('minggu');
            const tanggalTargetWrapper = document.getElementById('tanggal_target_wrapper');
            const tanggalTargetInput = document.getElementById('tanggal_target');
            const bulanWrapper = document.getElementById('bulan_wrapper');
            const tahunWrapper = document.getElementById('tahun_wrapper');

            const selectedOption = select.options[select.selectedIndex];

            if (selectedOption.value) {
                // Update nominal
                nominalInput.value = selectedOption.dataset.nominal;
                nominalInput.dispatchEvent(new Event('input'));

                const periode = selectedOption.dataset.periode;

                // Reset visibility
                mingguWrapper.style.display = 'none';
                tanggalTargetWrapper.style.display = 'none';
                bulanWrapper.style.display = 'block';
                tahunWrapper.style.display = 'block';
                
                if (periode === 'minggu') {
                    mingguWrapper.style.display = 'block';
                    mingguInput.required = true;
                    if (mingguInput.value == 0) mingguInput.value = 1;
                } else if (periode === 'hari') {
                    tanggalTargetWrapper.style.display = 'block';
                    tanggalTargetInput.required = true;
                    bulanWrapper.style.display = 'none';
                    tahunWrapper.style.display = 'none';
                } else {
                    mingguInput.required = false;
                    mingguInput.value = 0;
                    tanggalTargetInput.required = false;
                }
            } else {
                nominalInput.value = '';
                mingguWrapper.style.display = 'none';
                tanggalTargetWrapper.style.display = 'none';
            }
        }

        function toggleTanggalBayar() {
            const status = document.getElementById('status').value;
            const wrapper = document.getElementById('tanggal_bayar_wrapper');

            if (status === 'belum_bayar') {
                wrapper.style.display = 'none';
            } else {
                wrapper.style.display = 'block';
            }
        }

        // Initialize on load
        document.addEventListener('DOMContentLoaded', function() {
            toggleTanggalBayar();
        });
    </script>
@endsection
