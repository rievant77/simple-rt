@extends('layouts.admin')

@section('title', 'Manajemen User')
@section('header', 'Manajemen User')
@section('subheader', 'Kelola akun dan peran pengguna')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Manajemen User</span>
@endsection

@section('content')
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <form method="GET" class="flex flex-1 max-w-md">
            <div class="relative flex-1">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama atau email..."
                       class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            </div>
        </form>

        <div class="flex items-center space-x-2">
            <a href="{{ route('role-permissions.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                <i class="fas fa-sliders-h mr-2"></i>
                <span class="hidden sm:inline">Hak Akses Role</span>
                <span class="sm:hidden">Role</span>
            </a>
            <a href="{{ route('users.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-user-plus mr-2"></i>
                <span class="hidden sm:inline">Tambah User</span>
                <span class="sm:hidden">Tambah</span>
            </a>
        </div>
    </div>

    <!-- Desktop Table View -->
    <div class="hidden md:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full datatable">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jabatan</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($users as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                            @if($user->id === auth()->id())
                                <div class="text-xs text-blue-600">Akun Anda</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $user->email }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $user->role_label }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $user->jabatan ?? '-' }}</td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center space-x-1">
                                <a href="{{ route('users.edit', $user) }}" class="p-2 text-yellow-600 hover:text-yellow-700" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if($user->id !== auth()->id())
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline"
                                          data-confirm-delete="true"
                                          data-title="Hapus User?"
                                          data-text="User {{ $user->name }} akan dihapus permanen.">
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
                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">Belum ada user.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile Card View -->
    <div class="md:hidden space-y-3">
        @forelse($users as $user)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 {{ $user->id === auth()->id() ? 'ring-2 ring-blue-300' : '' }}">
            <div class="flex items-start justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">{{ $user->name }}</h3>
                        @if($user->id === auth()->id())
                            <span class="text-xs text-blue-600 font-medium">Akun Anda</span>
                        @endif
                    </div>
                </div>
                <div class="flex items-center space-x-1">
                    <a href="{{ route('users.edit', $user) }}" class="p-2 text-yellow-600 hover:text-yellow-700" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    @if($user->id !== auth()->id())
                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline"
                              data-confirm-delete="true"
                              data-title="Hapus User?"
                              data-text="User {{ $user->name }} akan dihapus permanen.">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 text-red-500 hover:text-red-700" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
            <div class="mt-3 space-y-2 text-sm">
                <div class="flex items-center text-gray-600">
                    <i class="fas fa-envelope w-5 text-gray-400"></i>
                    <span class="truncate">{{ $user->email }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-user-tag w-5 text-gray-400"></i>
                        <span>{{ $user->role_label }}</span>
                    </div>
                    @if($user->jabatan)
                    <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">{{ $user->jabatan }}</span>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center text-gray-500">
            <i class="fas fa-users text-4xl mb-2 text-gray-300"></i>
            <p>Belum ada user.</p>
        </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $users->links() }}
    </div>
@endsection
