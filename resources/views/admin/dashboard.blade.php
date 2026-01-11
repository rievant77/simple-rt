@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Dashboard')
@section('subheader', 'Selamat datang kembali, ' . Auth::user()->name)

@section('content')
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Saldo Kas -->
        <div class="bg-white p-6 relative overflow-hidden group transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
            <div class="absolute right-0 top-0 h-32 w-32 bg-indigo-50 rounded-full -mr-16 -mt-16 transition-all group-hover:bg-indigo-100"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 group-hover:scale-110 transition-transform">
                        <i class="fas fa-wallet text-2xl"></i>
                    </div>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Saldo Kas RT</p>
                    <h3 class="text-2xl font-bold text-gray-900 mt-1">Rp {{ number_format($saldoKas, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <!-- Total Warga -->
        <div class="bg-white p-6 relative overflow-hidden group transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
            <div class="absolute right-0 top-0 h-32 w-32 bg-emerald-50 rounded-full -mr-16 -mt-16 transition-all group-hover:bg-emerald-100"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 group-hover:scale-110 transition-transform">
                        <i class="fas fa-users text-2xl"></i>
                    </div>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Warga</p>
                    <h3 class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($totalWarga, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <!-- Total KK -->
        <div class="bg-white p-6 relative overflow-hidden group transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
            <div class="absolute right-0 top-0 h-32 w-32 bg-violet-50 rounded-full -mr-16 -mt-16 transition-all group-hover:bg-violet-100"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-violet-50 rounded-2xl flex items-center justify-center text-violet-600 group-hover:scale-110 transition-transform">
                         <i class="fas fa-home text-2xl"></i>
                    </div>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Jumlah KK</p>
                    <h3 class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($totalKK, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <!-- Tunggakan -->
        <div class="bg-white p-6 relative overflow-hidden group transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
            <div class="absolute right-0 top-0 h-32 w-32 bg-orange-50 rounded-full -mr-16 -mt-16 transition-all group-hover:bg-orange-100"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-orange-50 rounded-2xl flex items-center justify-center text-orange-600 group-hover:scale-110 transition-transform">
                        <i class="fas fa-exclamation-triangle text-2xl relative bottom-0.5"></i>
                    </div>
                    @if($tunggakan > 0)
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-700">Perhatian</span>
                    @endif
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Tunggakan</p>
                    <h3 class="text-2xl font-bold text-gray-900 mt-1">{{ $tunggakan }} KK</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Demographic Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-gradient-to-br from-pink-500 to-rose-500 rounded-2xl p-5 text-white shadow-lg shadow-pink-200 transaction-transform hover:-translate-y-1">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-white/20 rounded-xl backdrop-blur-sm">
                    <i class="fas fa-baby text-2xl"></i>
                </div>
                <div>
                    <p class="text-xs font-medium opacity-90 mb-1">Balita</p>
                    <p class="text-2xl font-bold">{{ $balita }}</p>
                </div>
            </div>
        </div>
        <div class="bg-gradient-to-br from-violet-500 to-purple-500 rounded-2xl p-5 text-white shadow-lg shadow-violet-200 transaction-transform hover:-translate-y-1">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-white/20 rounded-xl backdrop-blur-sm">
                    <i class="fas fa-person-pregnant text-2xl"></i>
                </div>
                <div>
                    <p class="text-xs font-medium opacity-90 mb-1">Ibu Hamil</p>
                    <p class="text-2xl font-bold">{{ $ibuHamil }}</p>
                </div>
            </div>
        </div>
        <div class="bg-gradient-to-br from-amber-500 to-orange-500 rounded-2xl p-5 text-white shadow-lg shadow-orange-200 transaction-transform hover:-translate-y-1">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-white/20 rounded-xl backdrop-blur-sm">
                    <i class="fas fa-person-cane text-2xl"></i>
                </div>
                <div>
                    <p class="text-xs font-medium opacity-90 mb-1">Lansia</p>
                    <p class="text-2xl font-bold">{{ $lansia }}</p>
                </div>
            </div>
        </div>
        <div class="bg-gradient-to-br from-cyan-500 to-blue-500 rounded-2xl p-5 text-white shadow-lg shadow-cyan-200 transaction-transform hover:-translate-y-1">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-white/20 rounded-xl backdrop-blur-sm">
                   <i class="fas fa-wheelchair text-2xl"></i>
                </div>
                <div>
                    <p class="text-xs font-medium opacity-90 mb-1">Disabilitas</p>
                    <p class="text-2xl font-bold">{{ $disabilitas }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Warga Menunggak -->
        <div class="lg:col-span-2 bg-white p-6 h-full">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <i class="fas fa-exclamation-circle text-red-500"></i>
                    Warga Menunggak Iuran
                </h3>
            </div>

            @if($wargaMenunggak->count() > 0)
                <div class="space-y-4">
                    @foreach($wargaMenunggak as $kk)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl hover:bg-red-50/50 transition-colors border border-gray-100">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100">
                                    <span class="text-sm font-bold text-gray-700">{{ substr($kk->kepalaKeluarga->nama ?? '?', 0, 1) }}</span>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900">{{ $kk->kepalaKeluarga->nama ?? 'N/A' }}</p>
                                    <p class="text-xs text-gray-500 font-medium">No KK: {{ $kk->no_kk }}</p>
                                </div>
                            </div>
                            <a href="{{ route('iuran.index', ['kk' => $kk->id]) }}" class="px-4 py-2 bg-white border border-gray-200 text-gray-700 text-sm font-medium rounded-xl hover:bg-gray-50 transition-all shadow-sm">
                                Detail
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <div class="w-16 h-16 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-check-circle text-3xl text-green-500"></i>
                    </div>
                    <p class="text-gray-900 font-medium">Luar biasa!</p>
                    <p class="text-sm text-gray-500 mt-1">Semua warga sudah lunas iuran bulan ini</p>
                </div>
            @endif
        </div>

        <!-- Aktivitas Terbaru -->
        <div class="bg-white p-6 h-full">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <i class="fas fa-clock text-blue-500"></i>
                    Aktivitas Terbaru
                </h3>
            </div>

            @if($aktivitas->count() > 0)
                <div class="relative pl-4 border-l-2 border-gray-100 space-y-8">
                    @foreach($aktivitas as $item)
                        <div class="relative">
                            <div class="absolute -left-[21px] top-1 w-3.5 h-3.5 rounded-full border-2 border-white {{ $item['color'] === 'green' ? 'bg-emerald-500 shadow-emerald-200 shadow-md' : 'bg-rose-500 shadow-rose-200 shadow-md' }}"></div>
                            <div>
                                <p class="text-xs text-gray-400 font-medium mb-0.5">{{ \Carbon\Carbon::parse($item['date'])->diffForHumans() }}</p>
                                <p class="text-sm text-gray-800 font-medium leading-relaxed">{{ $item['message'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12 text-gray-500">
                    <i class="fas fa-inbox text-4xl mb-3 opacity-30"></i>
                    <p class="text-sm">Belum ada aktivitas tercatat</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Quick Actions (Mobile Friendly) -->
    <div class="mt-8 bg-white p-6 lg:hidden">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Menu Cepat</h3>
        <div class="grid grid-cols-2 gap-4">
            @if(Auth::user()->canManageWarga())
            <a href="{{ route('warga.create') }}" class="flex flex-col items-center justify-center p-4 bg-blue-50/50 border border-blue-100 rounded-2xl hover:bg-blue-50 transition active:scale-95">
                <i class="fas fa-user-plus text-2xl text-blue-600 mb-2"></i>
                <span class="text-xs font-semibold text-blue-700">Tambah Warga</span>
            </a>
            @endif
            @if(Auth::user()->canManageKeuangan())
            <a href="{{ route('iuran.create') }}" class="flex flex-col items-center justify-center p-4 bg-emerald-50/50 border border-emerald-100 rounded-2xl hover:bg-emerald-50 transition active:scale-95">
                <i class="fas fa-file-invoice-dollar text-2xl text-emerald-600 mb-2"></i>
                <span class="text-xs font-semibold text-emerald-700">Input Iuran</span>
            </a>
            @endif
        </div>
    </div>
@endsection
