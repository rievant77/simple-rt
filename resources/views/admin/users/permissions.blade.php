@extends('layouts.admin')

@section('title', 'Hak Akses Role')
@section('header', 'Hak Akses Role')
@section('subheader', 'Atur modul yang bisa diakses setiap role')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <a href="{{ route('users.index') }}" class="hover:text-blue-600">Manajemen User</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Hak Akses Role</span>
@endsection

@section('content')
    <form action="{{ route('role-permissions.update') }}" method="POST" class="max-w-4xl">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 whitespace-nowrap">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th class="px-6 py-3">Role</th>
                        <th class="px-6 py-3 text-center">Warga</th>
                        <th class="px-6 py-3 text-center">Keuangan</th>
                        <th class="px-6 py-3 text-center">Surat</th>
                        <th class="px-6 py-3 text-center">Approve Surat</th>
                        <th class="px-6 py-3 text-center">Manajemen User</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($roles as $key => $label)
                        @php
                            $permission = $permissions->get($key);
                            $defaults = \App\Models\RolePermission::defaultForRole($key);
                        @endphp
                        <tr class="bg-white border-b hover:bg-gray-50">
                            <td class="px-6 py-4 font-bold text-gray-900">
                                {{ $label }}
                            </td>
                            <td class="px-6 py-3 text-center">
                                <input type="checkbox" name="permissions[{{ $key }}][manage_warga]" class="h-4 w-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500"
                                       {{ ($permission?->manage_warga ?? $defaults['manage_warga']) ? 'checked' : '' }}>
                            </td>
                            <td class="px-6 py-3 text-center">
                                <input type="checkbox" name="permissions[{{ $key }}][manage_keuangan]" class="h-4 w-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500"
                                       {{ ($permission?->manage_keuangan ?? $defaults['manage_keuangan']) ? 'checked' : '' }}>
                            </td>
                            <td class="px-6 py-3 text-center">
                                <input type="checkbox" name="permissions[{{ $key }}][manage_surat]" class="h-4 w-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500"
                                       {{ ($permission?->manage_surat ?? $defaults['manage_surat']) ? 'checked' : '' }}>
                            </td>
                            <td class="px-6 py-3 text-center">
                                <input type="checkbox" name="permissions[{{ $key }}][approve_surat]" class="h-4 w-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500"
                                       {{ ($permission?->approve_surat ?? $defaults['approve_surat']) ? 'checked' : '' }}>
                            </td>
                            <td class="px-6 py-3 text-center">
                                <input type="checkbox" name="permissions[{{ $key }}][manage_users]" class="h-4 w-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500"
                                       {{ ($permission?->manage_users ?? $defaults['manage_users']) ? 'checked' : '' }}>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex items-center justify-end space-x-3 mt-6">
            <a href="{{ route('users.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">Kembali</a>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-save mr-2"></i>
                Simpan Hak Akses
            </button>
        </div>
    </form>
@endsection
