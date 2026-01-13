@extends('layouts.admin')

@section('title', 'Preview Template - ' . $templateBeritaAcara->nama_template)
@section('header', 'Preview Template')
@section('subheader', $templateBeritaAcara->nama_template)

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <a href="{{ route('template-berita-acara.index') }}" class="hover:text-blue-600">Template Berita Acara</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Preview</span>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Preview Section -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Header Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-white/20 backdrop-blur rounded-lg flex items-center justify-center mr-4">
                            <i class="fas fa-file-contract text-white text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-white">{{ $templateBeritaAcara->nama_template }}</h2>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="px-2 py-0.5 text-xs font-medium rounded-full bg-white/20 text-white">
                                    {{ $templateBeritaAcara->kategori_label }}
                                </span>
                                @if($templateBeritaAcara->is_active)
                                    <span class="px-2 py-0.5 text-xs font-medium rounded-full bg-green-400/30 text-green-100">
                                        <i class="fas fa-check-circle mr-1"></i>Aktif
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 text-xs font-medium rounded-full bg-gray-400/30 text-gray-200">
                                        Nonaktif
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('template-berita-acara.edit', $templateBeritaAcara) }}"
                           class="px-4 py-2 bg-white/20 backdrop-blur text-white rounded-lg hover:bg-white/30 transition text-sm font-medium">
                            <i class="fas fa-edit mr-1.5"></i>Edit
                        </a>
                        <a href="{{ route('template-berita-acara.index') }}"
                           class="px-4 py-2 bg-white text-blue-600 rounded-lg hover:bg-gray-100 transition text-sm font-medium">
                            <i class="fas fa-arrow-left mr-1.5"></i>Kembali
                        </a>
                    </div>
                </div>
            </div>

            @if($templateBeritaAcara->deskripsi)
                <div class="px-6 py-3 bg-blue-50 border-b border-blue-100">
                    <p class="text-sm text-blue-800">
                        <i class="fas fa-info-circle mr-2"></i>{{ $templateBeritaAcara->deskripsi }}
                    </p>
                </div>
            @endif
        </div>

        <!-- Preview Content -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                <div class="flex items-center justify-between">
                    <h3 class="font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-eye text-blue-600 mr-2"></i>
                        Preview Dokumen
                    </h3>
                    <span class="text-xs text-gray-500 bg-white px-2 py-1 rounded border">
                        Placeholder otomatis sudah terisi
                    </span>
                </div>
            </div>
            <div class="p-6">
                <!-- Preview Frame -->
                <div class="bg-white border-2 border-gray-200 rounded-lg shadow-inner">
                    <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 flex items-center">
                        <div class="flex space-x-1.5">
                            <div class="w-3 h-3 rounded-full bg-red-400"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                            <div class="w-3 h-3 rounded-full bg-green-400"></div>
                        </div>
                        <span class="ml-4 text-xs text-gray-500">berita_acara_preview.doc</span>
                    </div>
                    <div class="p-8 bg-white min-h-[400px]" style="font-family: 'Times New Roman', Times, serif;">
                        <div class="prose max-w-none text-gray-800 leading-relaxed" style="white-space: pre-wrap; font-size: 14px;">{{ $previewContent }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Raw Template Code -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-code text-indigo-600 mr-2"></i>
                        Template Asli (dengan Placeholder)
                    </h3>
                    <button onclick="copyTemplate()" class="px-3 py-1.5 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center">
                        <i class="fas fa-copy mr-1.5"></i>Salin Template
                    </button>
                </div>
            </div>
            <div class="p-6">
                <div class="bg-gray-100 border-2 border-gray-300 p-6 rounded-lg">
                    <pre id="rawTemplate" class="text-sm text-gray-800 leading-relaxed whitespace-pre-wrap font-mono">{{ $templateBeritaAcara->konten_template }}</pre>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar Info -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Template Info -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
                <h3 class="font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-info-circle text-blue-600 mr-2"></i>Informasi Template
                </h3>
            </div>
            <div class="p-5 space-y-4">
                <div class="flex items-start">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                        <i class="fas fa-user text-blue-600"></i>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 uppercase tracking-wide">Dibuat oleh</span>
                        <p class="font-medium text-gray-900">{{ $templateBeritaAcara->creator->name ?? '-' }}</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                        <i class="fas fa-calendar-plus text-green-600"></i>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 uppercase tracking-wide">Tanggal Dibuat</span>
                        <p class="font-medium text-gray-900">{{ $templateBeritaAcara->created_at->translatedFormat('d F Y') }}</p>
                        <p class="text-xs text-gray-500">{{ $templateBeritaAcara->created_at->format('H:i') }} WIB</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                        <i class="fas fa-clock text-amber-600"></i>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 uppercase tracking-wide">Terakhir Update</span>
                        <p class="font-medium text-gray-900">{{ $templateBeritaAcara->updated_at->translatedFormat('d F Y') }}</p>
                        <p class="text-xs text-gray-500">{{ $templateBeritaAcara->updated_at->diffForHumans() }}</p>
                    </div>
                </div>

                @if($templateBeritaAcara->updater)
                <div class="flex items-start">
                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                        <i class="fas fa-user-edit text-purple-600"></i>
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 uppercase tracking-wide">Diupdate oleh</span>
                        <p class="font-medium text-gray-900">{{ $templateBeritaAcara->updater->name }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Placeholder Legend -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
                <h3 class="font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-code text-indigo-600 mr-2"></i>Placeholder dalam Template
                </h3>
            </div>
            <div class="p-5">
                @php
                    preg_match_all('/\{([^}]+)\}/', $templateBeritaAcara->konten_template, $matches);
                    $placeholders = array_unique($matches[0] ?? []);
                @endphp

                @if(count($placeholders) > 0)
                    <div class="space-y-2">
                        @foreach($placeholders as $ph)
                            <div class="flex items-center justify-between py-2 px-3 bg-gray-50 rounded-lg">
                                <code class="text-sm font-mono text-indigo-600">{{ $ph }}</code>
                                @if(in_array($ph, ['{tanggal}', '{waktu}', '{hari}', '{nama_rt}', '{nama_rw}', '{nama_kelurahan}', '{nama_kecamatan}', '{alamat_sekretariat}']))
                                    <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Auto</span>
                                @else
                                    <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full">Manual</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-500 text-center py-4">Tidak ada placeholder dalam template ini</p>
                @endif
            </div>
        </div>

        <!-- Tips -->
        <div class="bg-gradient-to-br from-yellow-50 to-amber-50 border border-yellow-200 rounded-xl p-5">
            <div class="flex items-start">
                <div class="w-8 h-8 bg-yellow-400 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                    <i class="fas fa-lightbulb text-white text-sm"></i>
                </div>
                <div>
                    <p class="font-medium text-yellow-800 mb-1">Tips Penggunaan</p>
                    <p class="text-sm text-yellow-700">
                        Placeholder bertanda <span class="bg-green-100 text-green-700 px-1 rounded text-xs">Auto</span> akan terisi otomatis saat digunakan.
                        Placeholder <span class="bg-yellow-100 text-yellow-700 px-1 rounded text-xs">Manual</span> perlu diisi saat membuat dokumen.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function copyTemplate() {
    const text = document.getElementById('rawTemplate').innerText;
    navigator.clipboard.writeText(text).then(() => {
        // Show toast or alert
        alert('Template berhasil disalin!');
    });
}
</script>
@endpush
@endsection
