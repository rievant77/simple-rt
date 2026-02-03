@extends('layouts.admin')

@section('title', 'Denda Ronda')
@section('header', 'Denda Ronda')
@section('subheader', 'Kelola denda ketidakhadiran ronda')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <a href="{{ route('ronda.index') }}" class="hover:text-blue-600">Jadwal Ronda</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Denda</span>
@endsection

@section('content')
    <div x-data="{
        selectedIds: [],
        metodeBayar: 'uang',
        penggunaan: 'kebutuhan_ronda',
        toggleAll(ids) {
            if (this.selectedIds.length === ids.length) {
                this.selectedIds = [];
            } else {
                this.selectedIds = [...ids];
            }
        },
        async bayarMassal() {
            if (this.selectedIds.length === 0) return;
            const metodeTeks = this.metodeBayar === 'beras' ? 'Beras' : 'Uang';
            const penggunaanTeks = this.penggunaan === 'kas' ? 'Masuk Kas' : 'Kebutuhan Ronda';
            const result = await Swal.fire({
                title: 'Lunasi ' + this.selectedIds.length + ' Denda?',
                html: 'Metode: <strong>' + metodeTeks + '</strong><br>Penggunaan: <strong>' + penggunaanTeks + '</strong><br><small>' +
                    (this.penggunaan === 'kas' && this.metodeBayar === 'uang' ? '(Akan masuk ke Kas)' : '(Tidak masuk ke Kas)') + '</small>',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Lunasi!',
                cancelButtonText: 'Batal'
            });
            if (result.isConfirmed) {
                const response = await fetch('{{ route('denda-ronda.bayar-massal') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ ids: this.selectedIds, metode_bayar: this.metodeBayar, penggunaan: this.penggunaan })
                });
                const data = await response.json();
                if (data.success) {
                    Swal.fire('Berhasil!', data.message, 'success').then(() => location.reload());
                }
            }
        }
    }">
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                <p class="text-sm font-medium text-gray-500">Total Belum Bayar</p>
                <p class="text-2xl font-bold text-red-600">Rp {{ number_format($totalDenda, 0, ',', '.') }}</p>
                <p class="text-xs text-gray-400 mt-1">{{ $countBelumBayar }} denda</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                <p class="text-sm font-medium text-gray-500">Total Sudah Dibayar</p>
                <p class="text-2xl font-bold text-green-600">Rp {{ number_format($totalLunas, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                <p class="text-sm font-medium text-gray-500">Total Keseluruhan</p>
                <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($totalDenda + $totalLunas, 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Filters & Actions -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
            <form method="GET" class="flex gap-3">
                <select name="status" onchange="this.form.submit()"
                    class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Status</option>
                    <option value="belum_bayar" {{ request('status') == 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
                    <option value="lunas" {{ request('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                </select>
            </form>

            <div x-show="selectedIds.length > 0" class="flex items-center gap-3 flex-wrap">
                <select x-model="metodeBayar" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="uang">💵 Bayar dengan Uang</option>
                    <option value="beras">🍚 Bayar dengan Beras</option>
                </select>
                <select x-model="penggunaan" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="kebutuhan_ronda">🌙 Kebutuhan Ronda</option>
                    <option value="kas">💰 Masuk Kas</option>
                </select>
                <button @click="bayarMassal()"
                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                    <i class="fas fa-check-double mr-2"></i>
                    Lunasi (<span x-text="selectedIds.length"></span>)
                </button>
            </div>
        </div>

        <!-- Data Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 w-10">
                                <input type="checkbox"
                                    @click="toggleAll(@json($denda->where('status', 'belum_bayar')->pluck('id')))"
                                    class="w-4 h-4 text-blue-600 border-gray-300 rounded">
                            </th>
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Warga</th>
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Nominal</th>
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($denda as $item)
                            <tr class="hover:bg-gray-50" :class="{ 'bg-blue-50': selectedIds.includes({{ $item->id }}) }">
                                <td class="px-4 py-3">
                                    @if($item->status === 'belum_bayar')
                                        <input type="checkbox" value="{{ $item->id }}"
                                            x-model.number="selectedIds"
                                            class="w-4 h-4 text-blue-600 border-gray-300 rounded">
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-600">
                                    {{ $item->kehadiranRonda->tanggal->format('d/m/Y') }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-gray-900">
                                        {{ $item->warga->nama_alias ?: $item->warga->nama }}
                                    </div>
                                    @if($item->kehadiranRonda->anggotaRonda->jadwalRonda)
                                        <div class="text-xs text-gray-500">
                                            {{ $item->kehadiranRonda->anggotaRonda->jadwalRonda->nama }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                    <div class="flex items-center gap-2">
                                        <span id="nominal-display-{{ $item->id }}">Rp {{ number_format($item->nominal, 0, ',', '.') }}</span>
                                        @if($item->status === 'belum_bayar' && Auth::user()->canManageRonda())
                                            <button type="button"
                                                onclick="editNominal({{ $item->id }}, {{ $item->nominal }})"
                                                class="text-gray-400 hover:text-blue-600 transition"
                                                title="Edit Nominal">
                                                <i class="fas fa-pencil-alt text-xs"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    @if($item->status === 'lunas')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            @if($item->metode_bayar === 'beras')
                                                🍚 Lunas (Beras)
                                            @else
                                                💵 Lunas (Uang)
                                            @endif
                                        </span>
                                        @if($item->penggunaan)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $item->penggunaan === 'kas' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700' }} mt-1">
                                                @if($item->penggunaan === 'kas')
                                                    💰 Masuk Kas
                                                @else
                                                    🌙 Kebutuhan Ronda
                                                @endif
                                            </span>
                                        @endif
                                        @if($item->tanggal_bayar)
                                            <div class="text-xs text-gray-400 mt-1">
                                                {{ $item->tanggal_bayar->format('d/m/Y') }}
                                            </div>
                                        @endif
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            <i class="fas fa-clock mr-1"></i> Belum Bayar
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @if($item->status === 'belum_bayar')
                                        <div class="flex flex-col items-center gap-2">
                                            <!-- Pembayaran Uang -->
                                            <div class="flex items-center gap-2">
                                                <form action="{{ route('denda-ronda.update', $item) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status" value="lunas">
                                                    <input type="hidden" name="metode_bayar" value="uang">
                                                    <input type="hidden" name="penggunaan" value="kebutuhan_ronda">
                                                    <input type="hidden" name="tanggal_bayar" value="{{ now()->format('Y-m-d') }}">
                                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-white bg-green-600 hover:bg-green-700 rounded-lg transition shadow-sm" title="Bayar Uang untuk Kebutuhan Ronda">
                                                        <i class="fas fa-money-bill-wave mr-1"></i> Uang (Ronda)
                                                    </button>
                                                </form>
                                                <form action="{{ route('denda-ronda.update', $item) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status" value="lunas">
                                                    <input type="hidden" name="metode_bayar" value="uang">
                                                    <input type="hidden" name="penggunaan" value="kas">
                                                    <input type="hidden" name="tanggal_bayar" value="{{ now()->format('Y-m-d') }}">
                                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition shadow-sm" title="Bayar Uang Masuk Kas">
                                                        <i class="fas fa-wallet mr-1"></i> Uang (Kas)
                                                    </button>
                                                </form>
                                            </div>
                                            <!-- Pembayaran Beras -->
                                            <form action="{{ route('denda-ronda.update', $item) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="lunas">
                                                <input type="hidden" name="metode_bayar" value="beras">
                                                <input type="hidden" name="penggunaan" value="kebutuhan_ronda">
                                                <input type="hidden" name="tanggal_bayar" value="{{ now()->format('Y-m-d') }}">
                                                <button type="submit" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-white bg-yellow-500 hover:bg-yellow-600 rounded-lg transition shadow-sm" title="Bayar dengan Beras">
                                                    <i class="fas fa-seedling mr-1"></i> Beras
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                    <i class="fas fa-money-bill-wave text-3xl mb-3 text-gray-300"></i>
                                    <p>Belum ada data denda</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-gray-200">
                {{ $denda->links() }}
            </div>
        </div>

        <!-- Info Box -->
        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <h4 class="text-sm font-semibold text-blue-900 mb-2">Keterangan Denda Ronda</h4>
            <div class="text-sm text-blue-800 space-y-1">
                <p><strong>⚠️ Status Kena Denda:</strong> Alpa (tanpa keterangan) dan Izin (dengan ijin)</p>
                <p><strong>✅ Bebas Denda:</strong> Hadir dan Sakit</p>
                <hr class="my-2 border-blue-200">
                <p><strong><i class="fas fa-money-bill-wave text-green-600"></i> Uang (Ronda):</strong> Dibayar uang untuk kebutuhan ronda malam itu</p>
                <p><strong><i class="fas fa-wallet text-blue-600"></i> Uang (Kas):</strong> Dibayar uang dan masuk ke Kas Kegiatan</p>
                <p><strong><i class="fas fa-seedling text-amber-600"></i> Beras:</strong> Dibayar beras, tidak masuk kas</p>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Format number with thousand separator
        function formatNumber(num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        // Parse formatted number back to raw value
        function parseFormattedNumber(str) {
            return parseInt(str.replace(/\./g, '')) || 0;
        }

        function editNominal(dendaId, currentNominal) {
            Swal.fire({
                title: 'Edit Nominal Denda',
                html: `
                    <div class="text-left">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nominal (Rp)</label>
                        <input type="text" id="nominal-input" value="${formatNumber(currentNominal)}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            oninput="this.value = formatNumber(parseFormattedNumber(this.value))">
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-save mr-1"></i> Simpan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#3B82F6',
                focusConfirm: false,
                didOpen: () => {
                    // Focus on input after modal opens
                    document.getElementById('nominal-input').focus();
                },
                preConfirm: () => {
                    const nominalStr = document.getElementById('nominal-input').value;
                    const nominal = parseFormattedNumber(nominalStr);
                    if (nominal < 0) {
                        Swal.showValidationMessage('Nominal harus >= 0');
                        return false;
                    }
                    return nominal;
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const nominal = result.value;

                    // Create form and submit
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '{{ route("denda-ronda.update", ["denda" => "__ID__"]) }}'.replace('__ID__', dendaId);

                    // CSRF token
                    const csrf = document.createElement('input');
                    csrf.type = 'hidden';
                    csrf.name = '_token';
                    csrf.value = document.querySelector('meta[name="csrf-token"]').content;
                    form.appendChild(csrf);

                    // Method spoofing
                    const method = document.createElement('input');
                    method.type = 'hidden';
                    method.name = '_method';
                    method.value = 'PUT';
                    form.appendChild(method);

                    // Status (keep as belum_bayar)
                    const status = document.createElement('input');
                    status.type = 'hidden';
                    status.name = 'status';
                    status.value = 'belum_bayar';
                    form.appendChild(status);

                    // Nominal
                    const nominalInput = document.createElement('input');
                    nominalInput.type = 'hidden';
                    nominalInput.name = 'nominal';
                    nominalInput.value = nominal;
                    form.appendChild(nominalInput);

                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }
    </script>
    @endpush
@endsection


