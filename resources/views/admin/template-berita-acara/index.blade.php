@extends('layouts.admin')

@section('title', 'Template Berita Acara')
@section('header', 'Template Berita Acara')
@section('subheader', 'Kelola template untuk berbagai jenis berita acara')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Template Berita Acara</span>
@endsection

@section('content')
<!-- Header Actions -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <form method="GET" class="flex flex-col sm:flex-row gap-3 flex-1">
            <div class="relative flex-1">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                    <i class="fas fa-search"></i>
                </span>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari template..."
                       class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-gray-50">
            </div>

            <select name="kategori" class="px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 bg-gray-50 min-w-[160px]">
                <option value="">Semua Kategori</option>
                <option value="rapat_rt" {{ request('kategori') == 'rapat_rt' ? 'selected' : '' }}>Rapat RT</option>
                <option value="rapat_rw" {{ request('kategori') == 'rapat_rw' ? 'selected' : '' }}>Rapat RW</option>
                <option value="kegiatan_sosial" {{ request('kategori') == 'kegiatan_sosial' ? 'selected' : '' }}>Kegiatan Sosial</option>
                <option value="pemeriksaan" {{ request('kategori') == 'pemeriksaan' ? 'selected' : '' }}>Pemeriksaan/Audit</option>
                <option value="musyawarah" {{ request('kategori') == 'musyawarah' ? 'selected' : '' }}>Musyawarah</option>
                <option value="lainnya" {{ request('kategori') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>

            <button type="submit" class="px-5 py-2.5 bg-gray-700 text-white rounded-lg hover:bg-gray-800 transition font-medium">
                <i class="fas fa-filter mr-2"></i>Filter
            </button>

            @if(request('search') || request('kategori'))
                <a href="{{ route('template-berita-acara.index') }}" class="px-5 py-2.5 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition text-center font-medium">
                    <i class="fas fa-times mr-1"></i>Reset
                </a>
            @endif
        </form>

        <a href="{{ route('template-berita-acara.create') }}" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-center font-medium shadow-sm">
            <i class="fas fa-plus mr-2"></i>Buat Template Baru
        </a>
    </div>
</div>

<!-- Desktop Table View -->
<div class="hidden md:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full datatable">
            <thead>
                <tr class="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        <i class="fas fa-file-alt mr-2 text-gray-400"></i>Nama Template
                    </th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        <i class="fas fa-tag mr-2 text-gray-400"></i>Kategori
                    </th>
                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        <i class="fas fa-toggle-on mr-2 text-gray-400"></i>Status
                    </th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        <i class="fas fa-user mr-2 text-gray-400"></i>Dibuat Oleh
                    </th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        <i class="fas fa-clock mr-2 text-gray-400"></i>Update
                    </th>
                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Aksi
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($templates as $template)
                    <tr class="hover:bg-blue-50/50 transition-colors duration-150">
                        <td class="px-6 py-4">
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-file-contract text-white text-sm"></i>
                                </div>
                                <div>
                                    <div class="font-semibold text-gray-900">{{ $template->nama_template }}</div>
                                    @if($template->deskripsi)
                                        <div class="text-sm text-gray-500 mt-0.5">{{ Str::limit($template->deskripsi, 50) }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full
                                @switch($template->kategori)
                                    @case('rapat_rt') bg-blue-100 text-blue-700 @break
                                    @case('rapat_rw') bg-purple-100 text-purple-700 @break
                                    @case('kegiatan_sosial') bg-green-100 text-green-700 @break
                                    @case('pemeriksaan') bg-orange-100 text-orange-700 @break
                                    @case('musyawarah') bg-cyan-100 text-cyan-700 @break
                                    @default bg-gray-100 text-gray-700
                                @endswitch
                            ">
                                {{ $template->kategori_label }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($template->is_active)
                                <span class="inline-flex items-center px-2.5 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full mr-1.5 animate-pulse"></span>
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-500">
                                    <span class="w-1.5 h-1.5 bg-gray-400 rounded-full mr-1.5"></span>
                                    Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-7 h-7 bg-gray-200 rounded-full flex items-center justify-center mr-2">
                                    <i class="fas fa-user text-gray-500 text-xs"></i>
                                </div>
                                <span class="text-sm text-gray-700">{{ $template->creator->name ?? '-' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-gray-600">{{ $template->updated_at->diffForHumans() }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center space-x-1">
                                <a href="{{ route('template-berita-acara.show', $template) }}"
                                   class="p-2 text-blue-600 hover:bg-blue-100 rounded-lg transition" title="Lihat Preview">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('template-berita-acara.edit', $template) }}"
                                   class="p-2 text-amber-600 hover:bg-amber-100 rounded-lg transition" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('template-berita-acara.destroy', $template) }}" method="POST" class="inline"
                                      data-confirm-delete="true" data-title="Hapus Template?" data-text="Template '{{ $template->nama_template }}' akan dihapus permanen.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-red-600 hover:bg-red-100 rounded-lg transition" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                    <i class="fas fa-file-contract text-4xl text-gray-300"></i>
                                </div>
                                <p class="text-gray-500 font-medium mb-1">Belum ada template berita acara</p>
                                <p class="text-gray-400 text-sm mb-4">Buat template baru untuk memulai</p>
                                <a href="{{ route('template-berita-acara.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm font-medium">
                                    <i class="fas fa-plus mr-2"></i>Buat Template
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Mobile Card View -->
<div class="md:hidden space-y-4">
    @forelse($templates as $template)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-4">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-start flex-1">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                            <i class="fas fa-file-contract text-white text-sm"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900 truncate">{{ $template->nama_template }}</h3>
                            <span class="inline-flex items-center mt-1 px-2 py-0.5 text-xs font-medium rounded-full bg-blue-100 text-blue-700">
                                {{ $template->kategori_label }}
                            </span>
                        </div>
                    </div>
                    @if($template->is_active)
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">Aktif</span>
                    @else
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-500">Nonaktif</span>
                    @endif
                </div>

                @if($template->deskripsi)
                    <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ $template->deskripsi }}</p>
                @endif

                <div class="flex items-center text-xs text-gray-500 mb-4">
                    <span class="flex items-center mr-4">
                        <i class="fas fa-user mr-1.5"></i>{{ $template->creator->name ?? '-' }}
                    </span>
                    <span class="flex items-center">
                        <i class="fas fa-clock mr-1.5"></i>{{ $template->updated_at->diffForHumans() }}
                    </span>
                </div>
            </div>

            <div class="flex border-t border-gray-100 divide-x divide-gray-100">
                <a href="{{ route('template-berita-acara.show', $template) }}" class="flex-1 py-3 text-center text-blue-600 hover:bg-blue-50 transition text-sm font-medium">
                    <i class="fas fa-eye mr-1.5"></i>Lihat
                </a>
                <a href="{{ route('template-berita-acara.edit', $template) }}" class="flex-1 py-3 text-center text-amber-600 hover:bg-amber-50 transition text-sm font-medium">
                    <i class="fas fa-edit mr-1.5"></i>Edit
                </a>
                <form action="{{ route('template-berita-acara.destroy', $template) }}" method="POST" class="flex-1"
                      data-confirm-delete="true" data-title="Hapus Template?" data-text="Template ini akan dihapus.">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full py-3 text-center text-red-600 hover:bg-red-50 transition text-sm font-medium">
                        <i class="fas fa-trash mr-1.5"></i>Hapus
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="text-center py-12 bg-white rounded-xl border border-gray-200">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-file-contract text-3xl text-gray-300"></i>
            </div>
            <p class="text-gray-500 font-medium mb-1">Belum ada template</p>
            <p class="text-gray-400 text-sm mb-4">Buat template baru untuk memulai</p>
            <a href="{{ route('template-berita-acara.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm font-medium">
                <i class="fas fa-plus mr-2"></i>Buat Template
            </a>
        </div>
    @endforelse
</div>

<!-- Pagination -->
@if($templates->hasPages())
    <div class="mt-6">
        {{ $templates->withQueryString()->links() }}
    </div>
@endif
@endsection
