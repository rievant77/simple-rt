@extends('layouts.admin')

@section('title', 'Edit Template')
@section('header', 'Edit Template')
@section('subheader', 'Edit template berita acara')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <a href="{{ route('template-berita-acara.index') }}" class="hover:text-blue-600">Template Berita Acara</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Edit</span>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <form method="POST" action="{{ route('template-berita-acara.update', $templateBeritaAcara) }}" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            @csrf
            @method('PUT')

            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Template *</label>
                    <input type="text" name="nama_template" value="{{ old('nama_template', $templateBeritaAcara->nama_template) }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('nama_template')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kategori *</label>
                    <select name="kategori" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">-- Pilih Kategori --</option>
                        <option value="rapat_rt" {{ old('kategori', $templateBeritaAcara->kategori) == 'rapat_rt' ? 'selected' : '' }}>Rapat RT</option>
                        <option value="rapat_rw" {{ old('kategori', $templateBeritaAcara->kategori) == 'rapat_rw' ? 'selected' : '' }}>Rapat RW</option>
                        <option value="kegiatan_sosial" {{ old('kategori', $templateBeritaAcara->kategori) == 'kegiatan_sosial' ? 'selected' : '' }}>Kegiatan Sosial</option>
                        <option value="pemeriksaan" {{ old('kategori', $templateBeritaAcara->kategori) == 'pemeriksaan' ? 'selected' : '' }}>Pemeriksaan/Audit</option>
                        <option value="musyawarah" {{ old('kategori', $templateBeritaAcara->kategori) == 'musyawarah' ? 'selected' : '' }}>Musyawarah</option>
                        <option value="lainnya" {{ old('kategori', $templateBeritaAcara->kategori) == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    @error('kategori')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi (Opsional)</label>
                    <textarea name="deskripsi" rows="2"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('deskripsi', $templateBeritaAcara->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Konten Template *</label>
                    <textarea name="konten_template" id="konten_template" rows="15"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('konten_template', $templateBeritaAcara->konten_template) }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">
                        <i class="fas fa-info-circle mr-1"></i>
                        Gunakan placeholder di panel samping untuk membuat template dinamis.
                    </p>
                    @error('konten_template')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $templateBeritaAcara->is_active) ? 'checked' : '' }}
                               class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">Template Aktif</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end space-x-3 mt-6 pt-6 border-t border-gray-200">
                <a href="{{ route('template-berita-acara.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-save mr-2"></i>Update Template
                </button>
            </div>
        </form>
    </div>

    <div class="lg:col-span-1">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sticky top-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-code text-blue-600 mr-2"></i>Placeholder Tersedia
            </h3>

            @foreach($placeholders as $group => $items)
                <div class="mb-5">
                    <h4 class="text-sm font-semibold text-gray-700 mb-2">{{ $group }}</h4>
                    <div class="space-y-2">
                        @foreach($items as $placeholder => $description)
                            <div class="p-2 bg-gray-50 rounded border border-gray-200 hover:bg-blue-50 hover:border-blue-300 transition cursor-pointer"
                                 onclick="insertPlaceholder('{{ $placeholder }}')">
                                <div class="flex items-start justify-between">
                                    <code class="text-xs font-mono text-blue-600 bg-white px-2 py-1 rounded">{{ $placeholder }}</code>
                                    <button type="button" class="text-gray-400 hover:text-blue-600" title="Klik untuk insert">
                                        <i class="fas fa-plus text-xs"></i>
                                    </button>
                                </div>
                                <p class="text-xs text-gray-600 mt-1">{{ $description }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function insertPlaceholder(placeholder) {
    const textarea = document.getElementById('konten_template');
    const startPos = textarea.selectionStart;
    const endPos = textarea.selectionEnd;
    const textBefore = textarea.value.substring(0, startPos);
    const textAfter = textarea.value.substring(endPos);

    textarea.value = textBefore + placeholder + textAfter;
    textarea.focus();
    textarea.selectionStart = textarea.selectionEnd = startPos + placeholder.length;
}
</script>
@endpush
