@extends('layouts.admin')

@section('title', 'Struktur Organisasi')
@section('header', 'Struktur Organisasi RT')
@section('subheader', 'Bagan struktur kepengurusan RT')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Struktur Organisasi</span>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Controls -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <span class="text-sm text-gray-600"><i class="fas fa-info-circle text-blue-500 mr-1"></i> Klik kartu untuk edit, atau tambah anggota baru</span>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" id="btn-add" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition text-sm">
                    <i class="fas fa-plus mr-1"></i> Tambah Anggota
                </button>
                <button type="button" id="btn-export" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition text-sm">
                    <i class="fas fa-download mr-1"></i> Export PNG
                </button>
            </div>
        </div>
    </div>

    <!-- Org Chart Container -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 overflow-x-auto" id="orgchart-wrapper">
        <div id="orgchart-container" class="min-w-max">
            @php
                $data = json_decode($organigramData, true);
            @endphp

            <!-- Level 1: Ketua RT -->
            <div class="flex flex-col items-center">
                <!-- Root Node -->
                <div class="org-card root-card" data-id="root" data-name="{{ $data['name'] ?? 'Ketua RT' }}" data-title="{{ $data['title'] ?? 'Ketua RT' }}">
                    <div class="org-avatar">
                        <i class="fas fa-user-tie text-2xl"></i>
                    </div>
                    <div class="org-info">
                        <h3 class="org-name">{{ $data['name'] ?? 'Ketua RT' }}</h3>
                        <p class="org-title">{{ $data['title'] ?? 'Ketua RT' }}</p>
                    </div>
                </div>

                <!-- Connector Line Down -->
                @if(!empty($data['children']))
                <div class="connector-vertical"></div>
                <div class="connector-horizontal" style="width: {{ count($data['children']) > 1 ? ((count($data['children']) - 1) * 220) : 0 }}px;"></div>

                <!-- Level 2: Children -->
                <div class="flex justify-center gap-8 mt-0">
                    @foreach($data['children'] as $index => $child)
                    <div class="flex flex-col items-center">
                        <div class="connector-vertical-up"></div>
                        <div class="org-card child-card" data-id="child-{{ $index }}" data-name="{{ $child['name'] }}" data-title="{{ $child['title'] }}" data-parent="root">
                            <div class="org-avatar child-avatar">
                                <i class="fas fa-user text-xl"></i>
                            </div>
                            <div class="org-info">
                                <h3 class="org-name">{{ $child['name'] }}</h3>
                                <p class="org-title">{{ $child['title'] }}</p>
                            </div>
                        </div>

                        <!-- Level 3: Grandchildren -->
                        @if(!empty($child['children']))
                        <div class="connector-vertical"></div>
                        <div class="flex flex-col gap-3 mt-2">
                            @foreach($child['children'] as $gIndex => $grandchild)
                            <div class="org-card grandchild-card" data-id="grandchild-{{ $index }}-{{ $gIndex }}" data-name="{{ $grandchild['name'] }}" data-title="{{ $grandchild['title'] }}" data-parent="child-{{ $index }}">
                                <div class="org-avatar grandchild-avatar">
                                    <i class="fas fa-user text-sm"></i>
                                </div>
                                <div class="org-info">
                                    <h3 class="org-name text-sm">{{ $grandchild['name'] }}</h3>
                                    <p class="org-title text-xs">{{ $grandchild['title'] }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Legend -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
        <h4 class="text-sm font-bold text-gray-700 mb-3">Keterangan Warna:</h4>
        <div class="flex flex-wrap gap-4">
            <div class="flex items-center gap-2">
                <div class="w-4 h-4 rounded bg-gradient-to-r from-slate-700 to-slate-900"></div>
                <span class="text-sm text-gray-600">Ketua RT (Pimpinan)</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="w-4 h-4 rounded bg-gradient-to-r from-indigo-500 to-purple-600"></div>
                <span class="text-sm text-gray-600">Pengurus Inti</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="w-4 h-4 rounded bg-gradient-to-r from-emerald-500 to-teal-600"></div>
                <span class="text-sm text-gray-600">Koordinator Seksi</span>
            </div>
        </div>
    </div>
</div>

<!-- Edit/Add Modal -->
<div id="edit-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md mx-4">
        <div class="p-6 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-bold text-gray-900" id="modal-title">Edit Anggota</h3>
            <button type="button" id="btn-close-modal" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form id="member-form">
            <div class="p-6 space-y-4">
                <input type="hidden" id="edit-id" value="">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" id="edit-name" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jabatan <span class="text-red-500">*</span></label>
                    <input type="text" id="edit-title" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Contoh: Wakil Ketua RT, Sekretaris" required>
                </div>
                <div id="parent-field">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Atasan <span class="text-red-500">*</span></label>
                    <select id="edit-parent" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih Atasan --</option>
                    </select>
                </div>
            </div>
            <div class="p-6 border-t border-gray-200 flex justify-between">
                <button type="button" id="btn-delete" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition text-sm hidden">
                    <i class="fas fa-trash mr-1"></i> Hapus
                </button>
                <div class="flex gap-2 ml-auto">
                    <button type="button" id="btn-cancel" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition text-sm">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm">
                        <i class="fas fa-save mr-1"></i> Simpan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    #orgchart-container { display: flex; justify-content: center; padding: 20px; }

    .org-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        min-width: 160px;
        max-width: 180px;
    }

    .org-card:hover { transform: translateY(-4px); box-shadow: 0 12px 40px -8px rgba(0,0,0,0.15); }

    .root-card {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        color: white;
        box-shadow: 0 8px 30px -4px rgba(30,41,59,0.4);
    }

    .root-card .org-avatar {
        width: 60px; height: 60px;
        background: rgba(255,255,255,0.15);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 12px;
    }

    .root-card .org-name { font-weight: 700; font-size: 15px; margin-bottom: 4px; }
    .root-card .org-title { font-size: 11px; opacity: 0.8; text-transform: uppercase; }

    .child-card {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        color: white;
        box-shadow: 0 6px 24px -4px rgba(79,70,229,0.35);
    }

    .child-card .org-avatar {
        width: 50px; height: 50px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 10px;
    }

    .child-card .org-name { font-weight: 600; font-size: 13px; margin-bottom: 4px; }
    .child-card .org-title { font-size: 10px; opacity: 0.85; }

    .grandchild-card {
        background: linear-gradient(135deg, #059669 0%, #0d9488 100%);
        color: white;
        box-shadow: 0 4px 16px -4px rgba(5,150,105,0.3);
        min-width: 140px; padding: 14px;
    }

    .grandchild-card .org-avatar {
        width: 36px; height: 36px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 8px;
    }

    .connector-vertical { width: 3px; height: 30px; background: linear-gradient(180deg, #94a3b8, #cbd5e1); border-radius: 2px; }
    .connector-vertical-up { width: 3px; height: 30px; background: linear-gradient(180deg, #cbd5e1, #94a3b8); border-radius: 2px; }
    .connector-horizontal { height: 3px; background: #94a3b8; border-radius: 2px; }
</style>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script>
$(function() {
    let orgData = {!! $organigramData !!};

    function closeModal() { $('#edit-modal').removeClass('flex').addClass('hidden'); }

    function populateParentDropdown(excludeId) {
        const $select = $('#edit-parent').empty().append('<option value="">-- Pilih Atasan --</option>');
        $('.org-card').each(function() {
            const id = $(this).data('id'), name = $(this).data('name'), title = $(this).data('title');
            if (id !== excludeId) $select.append(`<option value="${id}">${name} (${title})</option>`);
        });
    }

    $('.org-card').on('click', function() {
        const id = $(this).data('id'), name = $(this).data('name'), title = $(this).data('title'), parent = $(this).data('parent') || '';
        $('#edit-id').val(id); $('#edit-name').val(name); $('#edit-title').val(title);
        $('#modal-title').text('Edit Anggota');
        id === 'root' ? ($('#btn-delete, #parent-field').addClass('hidden')) : ($('#btn-delete').removeClass('hidden'), $('#parent-field').removeClass('hidden'));
        populateParentDropdown(id); $('#edit-parent').val(parent);
        $('#edit-modal').removeClass('hidden').addClass('flex');
    });

    $('#btn-add').on('click', function() {
        $('#edit-id, #edit-name, #edit-title').val('');
        $('#modal-title').text('Tambah Anggota Baru');
        $('#btn-delete').addClass('hidden'); $('#parent-field').removeClass('hidden');
        populateParentDropdown('');
        $('#edit-modal').removeClass('hidden').addClass('flex');
    });

    $('#btn-cancel, #btn-close-modal').on('click', closeModal);
    $('#edit-modal').on('click', function(e) { if (e.target === this) closeModal(); });

    $('#member-form').on('submit', function(e) {
        e.preventDefault();
        const id = $('#edit-id').val(), name = $('#edit-name').val().trim(), title = $('#edit-title').val().trim(), parent = $('#edit-parent').val();
        if (!name || !title) { alert('Nama dan Jabatan wajib diisi!'); return; }
        if (!id && !parent) { alert('Pilih Atasan!'); return; }

        if (id) updateNode(orgData, id, name, title);
        else addNode(orgData, name, title, parent);
        saveData();
    });

    $('#btn-delete').on('click', function() {
        if (confirm('Hapus anggota ini?')) { deleteNode(orgData, $('#edit-id').val()); saveData(); }
    });

    function updateNode(data, id, name, title) {
        if (id === 'root') { data.name = name; data.title = title; return; }
        if (data.children) data.children.forEach((c, i) => { if (`child-${i}` === id) { c.name = name; c.title = title; } });
    }

    function addNode(data, name, title, parentId) {
        if (parentId === 'root') { if (!data.children) data.children = []; data.children.push({ name, title }); }
    }

    function deleteNode(data, id) {
        if (data.children) data.children = data.children.filter((c, i) => `child-${i}` !== id);
    }

    function saveData() {
        $.ajax({
            url: '{{ route("organigram.update") }}', method: 'PUT',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            contentType: 'application/json',
            data: JSON.stringify({ organigram_data: JSON.stringify(orgData) }),
            success: () => location.reload(),
            error: (xhr) => alert('Gagal menyimpan: ' + (xhr.responseJSON?.message || 'Error'))
        });
    }

    $('#btn-export').on('click', function() {
        const $btn = $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Export...');
        html2canvas(document.getElementById('orgchart-wrapper'), { backgroundColor: '#fff', scale: 2 }).then(canvas => {
            const link = document.createElement('a');
            link.download = 'struktur-organisasi-rt.png';
            link.href = canvas.toDataURL();
            link.click();
            $btn.prop('disabled', false).html('<i class="fas fa-download mr-1"></i> Export PNG');
        });
    });
});
</script>
@endpush
