@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Dashboard')
@section('subheader', 'Selamat datang, ' . Auth::user()->name)

@section('breadcrumb')
    <span class="text-blue-600">Dashboard</span>
@endsection

@section('content')
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Saldo Kas -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Saldo Kas RT</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">Rp {{ number_format($saldoKas, 0, ',', '.') }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-wallet text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Warga -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Warga</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($totalWarga, 0, ',', '.') }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total KK -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Jumlah KK</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($totalKK, 0, ',', '.') }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-home text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Tunggakan -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Tunggakan</p>
                    <p class="text-2xl font-bold text-red-600 mt-1">{{ $tunggakan }} KK</p>
                </div>
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Demographic Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-gradient-to-br from-pink-500 to-rose-500 rounded-xl p-4 text-white">
            <div class="flex items-center space-x-3">
                <i class="fas fa-baby text-2xl opacity-80"></i>
                <div>
                    <p class="text-sm opacity-80">Balita</p>
                    <p class="text-xl font-bold">{{ $balita }}</p>
                </div>
            </div>
        </div>
        <div class="bg-gradient-to-br from-purple-500 to-indigo-500 rounded-xl p-4 text-white">
            <div class="flex items-center space-x-3">
                <i class="fas fa-person-pregnant text-2xl opacity-80"></i>
                <div>
                    <p class="text-sm opacity-80">Ibu Hamil</p>
                    <p class="text-xl font-bold">{{ $ibuHamil }}</p>
                </div>
            </div>
        </div>
        <div class="bg-gradient-to-br from-amber-500 to-orange-500 rounded-xl p-4 text-white">
            <div class="flex items-center space-x-3">
                <i class="fas fa-person-cane text-2xl opacity-80"></i>
                <div>
                    <p class="text-sm opacity-80">Lansia</p>
                    <p class="text-xl font-bold">{{ $lansia }}</p>
                </div>
            </div>
        </div>
        <div class="bg-gradient-to-br from-teal-500 to-cyan-500 rounded-xl p-4 text-white">
            <div class="flex items-center space-x-3">
                <i class="fas fa-wheelchair text-2xl opacity-80"></i>
                <div>
                    <p class="text-sm opacity-80">Disabilitas</p>
                    <p class="text-xl font-bold">{{ $disabilitas }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Warga Menunggak -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="p-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    <i class="fas fa-exclamation-circle text-red-500 mr-2"></i>
                    Warga Menunggak Iuran
                </h3>
            </div>
            <div class="p-4">
                @if($wargaMenunggak->count() > 0)
                    <div class="space-y-3">
                        @foreach($wargaMenunggak as $kk)
                            <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-user text-red-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $kk->kepalaKeluarga->nama ?? 'N/A' }}</p>
                                        <p class="text-sm text-gray-500">{{ $kk->no_kk }}</p>
                                    </div>
                                </div>
                                <a href="{{ route('iuran.index', ['kk' => $kk->id]) }}" class="text-sm text-blue-600 hover:underline">
                                    Lihat Detail
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-check-circle text-4xl text-green-500 mb-2"></i>
                        <p>Semua warga sudah lunas!</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Aktivitas Terbaru -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="p-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">
                    <i class="fas fa-clock text-blue-500 mr-2"></i>
                    Aktivitas Terbaru
                </h3>
            </div>
            <div class="p-4">
                @if($aktivitas->count() > 0)
                    <div class="space-y-3">
                        @foreach($aktivitas as $item)
                            <div class="flex items-start space-x-3">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center {{ $item['color'] === 'green' ? 'bg-green-100' : 'bg-red-100' }}">
                                    <i class="fas {{ $item['icon'] }} text-sm {{ $item['color'] === 'green' ? 'text-green-600' : 'text-red-600' }}"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm text-gray-900">{{ $item['message'] }}</p>
                                    <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($item['date'])->diffForHumans() }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-inbox text-3xl mb-2"></i>
                        <p>Belum ada aktivitas</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Quick Actions (Mobile Friendly) -->
    <div class="mt-6 bg-white rounded-xl shadow-sm border border-gray-200 p-4 lg:hidden">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Menu Cepat</h3>
        <div class="grid grid-cols-3 gap-3">
            @if(Auth::user()->canManageWarga())
            <a href="{{ route('warga.create') }}" class="flex flex-col items-center p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition">
                <i class="fas fa-user-plus text-blue-600 text-xl mb-1"></i>
                <span class="text-xs text-center text-gray-700">Tambah Warga</span>
            </a>
            @endif
            @if(Auth::user()->canManageKeuangan())
            <a href="{{ route('iuran.create') }}" class="flex flex-col items-center p-3 bg-green-50 rounded-lg hover:bg-green-100 transition">
                <i class="fas fa-money-bill text-green-600 text-xl mb-1"></i>
                <span class="text-xs text-center text-gray-700">Input Iuran</span>
            </a>
            @endif
            @if(Auth::user()->canManageSurat())
            <a href="{{ route('surat.create') }}" class="flex flex-col items-center p-3 bg-purple-50 rounded-lg hover:bg-purple-100 transition">
                <i class="fas fa-file-alt text-purple-600 text-xl mb-1"></i>
                <span class="text-xs text-center text-gray-700">Buat Surat</span>
            </a>
            @endif
        </div>
    </div>
@endsection
