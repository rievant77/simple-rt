@extends('layouts.admin')

@section('title', 'Notifikasi')
@section('header', 'Notifikasi')
@section('subheader', 'Daftar semua notifikasi Anda')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Notifikasi</span>
@endsection

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <!-- Header -->
    <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-indigo-600 to-violet-600 flex items-center justify-between">
        <h2 class="text-lg font-semibold text-white flex items-center">
            <i class="fas fa-bell mr-2"></i>Semua Notifikasi
        </h2>
        @if($notifications->where('is_read', false)->count() > 0)
            <form action="{{ route('notifications.read-all') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 bg-white/20 text-white text-sm rounded-lg hover:bg-white/30 transition">
                    <i class="fas fa-check-double mr-1"></i>Tandai Semua Dibaca
                </button>
            </form>
        @endif
    </div>

    <!-- Notifications List -->
    <div class="divide-y divide-gray-100">
        @forelse($notifications as $notification)
            <div class="flex items-start gap-4 px-6 py-4 hover:bg-gray-50 transition {{ !$notification->is_read ? 'bg-blue-50/50' : '' }}">
                <div class="flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center {{ $notification->bg_class }}">
                    <i class="{{ $notification->icon_class }}"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="font-medium text-gray-900">{{ $notification->title }}</p>
                            <p class="text-sm text-gray-600 mt-0.5">{{ $notification->message }}</p>
                        </div>
                        @if(!$notification->is_read)
                            <span class="w-2 h-2 bg-blue-500 rounded-full flex-shrink-0 mt-2"></span>
                        @endif
                    </div>
                    <div class="flex items-center gap-4 mt-2">
                        <span class="text-xs text-gray-500">
                            <i class="fas fa-clock mr-1"></i>{{ $notification->created_at->diffForHumans() }}
                        </span>
                        @if($notification->link)
                            <a href="{{ $notification->link }}" class="text-xs text-indigo-600 hover:text-indigo-700">
                                <i class="fas fa-external-link-alt mr-1"></i>Lihat Detail
                            </a>
                        @endif
                        @if(!$notification->is_read)
                            <form action="{{ route('notifications.read', $notification) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-xs text-green-600 hover:text-green-700">
                                    <i class="fas fa-check mr-1"></i>Tandai Dibaca
                                </button>
                            </form>
                        @endif
                        <form action="{{ route('notifications.destroy', $notification) }}" method="POST" class="inline"
                              data-confirm-delete="true" data-title="Hapus Notifikasi?" data-text="Notifikasi ini akan dihapus.">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-red-600 hover:text-red-700">
                                <i class="fas fa-trash mr-1"></i>Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="px-6 py-16 text-center">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-bell-slash text-3xl text-gray-300"></i>
                </div>
                <p class="text-gray-500 font-medium">Tidak ada notifikasi</p>
                <p class="text-sm text-gray-400 mt-1">Notifikasi baru akan muncul di sini</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($notifications->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $notifications->links() }}
        </div>
    @endif
</div>
@endsection
