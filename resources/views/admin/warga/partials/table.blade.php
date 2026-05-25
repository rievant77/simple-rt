@php
    if (!function_exists('sortUrl')) {
        function sortUrl($field)
        {
            $params = request()->all();
            $params['sort'] = $field;
            $params['order'] = (request('sort') === $field && request('order', 'asc') === 'asc') ? 'desc' : 'asc';
            return request()->fullUrlWithQuery($params);
        }
    }

    if (!function_exists('sortIcon')) {
        function sortIcon($field)
        {
            if (request('sort') !== $field)
                return '<i class="fas fa-sort text-gray-300 ml-1"></i>';
            return request('order', 'asc') === 'asc'
                ? '<i class="fas fa-sort-up text-blue-600 ml-1"></i>'
                : '<i class="fas fa-sort-down text-blue-600 ml-1"></i>';
        }
    }
@endphp

<div class="flex items-center justify-between mb-4">
    <div class="flex items-center space-x-2">
        <span class="text-sm text-gray-700">Tampilkan</span>
        <select data-no-select2 @change="perPage = Number($el.value); loadPage()" class="form-select text-sm border-gray-300 rounded-lg shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
            <option value="15" {{ request('per_page') == 15 ? 'selected' : '' }}>15</option>
            <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
            <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
        </select>
        <span class="text-sm text-gray-700">data</span>
    </div>
    <div class="text-sm text-gray-500">
        Total: {{ $warga->total() }} data
    </div>
    <!-- Hidden element to pass IDs to Alpine -->
    <div id="page-ids" data-ids="{{ json_encode($warga->pluck('id')) }}" class="hidden"></div>
</div>

<div class="md:hidden space-y-3">
    @forelse($warga as $w)
        <article class="bg-white rounded-xl shadow-sm border border-gray-200 p-4"
            :class="{ 'ring-2 ring-blue-300 bg-blue-50': selectedIds.includes({{ $w->id }}) }">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-center min-w-0">
                    @if($w->foto)
                        <img class="h-10 w-10 rounded-full object-cover mr-3 border border-gray-200"
                            src="{{ asset('uploads/' . $w->foto) }}" alt="{{ $w->nama_lengkap }}"
                            onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($w->nama_lengkap) }}&background=random&size=64&bold=true'">
                    @else
                        <img class="h-10 w-10 rounded-full object-cover mr-3 border border-gray-200"
                            src="https://ui-avatars.com/api/?name={{ urlencode($w->nama_lengkap) }}&background=random&size=64&bold=true"
                            alt="{{ $w->nama_lengkap }}">
                    @endif
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate">{{ $w->nama_lengkap }}</p>
                        <p class="text-xs text-gray-500">NIK: <span class="font-mono">{{ $w->nik }}</span></p>
                    </div>
                </div>
                @if(Auth::user()->canManageWarga())
                    <input type="checkbox" :checked="selectedIds.includes({{ $w->id }})"
                        @click.stop="toggleItem({{ $w->id }})"
                        class="w-5 h-5 mt-0.5 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                @endif
            </div>

            <div class="mt-3 grid grid-cols-2 gap-2 text-xs">
                <div class="bg-gray-50 rounded-lg px-3 py-2">
                    <span class="text-gray-500">L/P</span>
                    <p class="font-medium text-gray-800">{{ $w->jenis_kelamin }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg px-3 py-2">
                    <span class="text-gray-500">Usia</span>
                    <p class="font-medium text-gray-800">{{ $w->usia }} th</p>
                </div>
                <div class="bg-gray-50 rounded-lg px-3 py-2">
                    <span class="text-gray-500">No. HP</span>
                    <p class="font-medium text-gray-800 truncate">{{ $w->no_hp ?? '-' }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg px-3 py-2">
                    <span class="text-gray-500">Status</span>
                    <p class="font-medium text-gray-800">{{ ucfirst($w->status_tinggal) }}</p>
                </div>
            </div>

            <div class="mt-3 flex flex-wrap gap-2">
                <a href="{{ route('warga.show', $w) }}"
                    class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100">
                    <i class="fas fa-eye mr-1.5"></i>Lihat
                </a>
                @if(Auth::user()->canManageWarga())
                    <a href="{{ route('warga.edit', $w) }}"
                        class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100">
                        <i class="fas fa-edit mr-1.5"></i>Ubah
                    </a>
                    <form action="{{ route('warga.destroy', $w) }}" method="POST" class="inline"
                        data-confirm-delete="true" data-title="Hapus Warga?"
                        data-text="Data warga {{ $w->nama_lengkap }} akan dihapus permanen.">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-lg bg-red-50 text-red-700 hover:bg-red-100">
                            <i class="fas fa-trash mr-1.5"></i>Hapus
                        </button>
                    </form>
                @endif
            </div>
        </article>
    @empty
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 px-4 py-8 text-center text-gray-500">
            <i class="fas fa-users text-4xl mb-2"></i>
            <p>Belum ada data warga</p>
        </div>
    @endforelse
</div>

<div class="hidden md:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-x-auto">
    <table class="w-full min-w-[800px]">
        <thead class="bg-gray-50">
            <tr>
                @if(Auth::user()->canManageWarga())
                    <th class="px-4 py-3 w-10 no-sort">
                        <input type="checkbox" @click="toggleAll()" :checked="allSelected"
                            class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    </th>
                @endif
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase w-40">
                    <a href="#" @click.prevent="loadPage('{{ sortUrl('nik') }}')" class="flex items-center hover:text-blue-600">
                        NIK {!! sortIcon('nik') !!}
                    </a>
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                    <a href="#" @click.prevent="loadPage('{{ sortUrl('nama') }}')" class="flex items-center hover:text-blue-600">
                        Nama {!! sortIcon('nama') !!}
                    </a>
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                    <a href="#" @click.prevent="loadPage('{{ sortUrl('jenis_kelamin') }}')" class="flex items-center hover:text-blue-600">
                        L/P {!! sortIcon('jenis_kelamin') !!}
                    </a>
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                    <a href="#" @click.prevent="loadPage('{{ sortUrl('usia') }}')" class="flex items-center hover:text-blue-600">
                        Usia {!! sortIcon('usia') !!}
                    </a>
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. HP</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                    <a href="#" @click.prevent="loadPage('{{ sortUrl('status_tinggal') }}')" class="flex items-center hover:text-blue-600">
                        Status {!! sortIcon('status_tinggal') !!}
                    </a>
                </th>
                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase no-sort">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($warga as $w)
                <tr class="hover:bg-gray-50 cursor-pointer" @if(Auth::user()->canManageWarga())
                @dblclick="toggleItem({{ $w->id }})" @endif
                    :class="{ 'bg-blue-50': selectedIds.includes({{ $w->id }}) }">
                    @if(Auth::user()->canManageWarga())
                        <td class="px-4 py-3">
                            <input type="checkbox" :checked="selectedIds.includes({{ $w->id }})"
                                @click.stop="toggleItem({{ $w->id }})"
                                class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        </td>
                    @endif
                    <td class="px-4 py-3 text-sm font-mono text-gray-900">{{ $w->nik }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center">
                            @if($w->foto)
                                <img class="h-8 w-8 rounded-full object-cover mr-3 border border-gray-200"
                                    src="{{ asset('uploads/' . $w->foto) }}" alt="{{ $w->nama_lengkap }}"
                                    onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($w->nama_lengkap) }}&background=random&size=64&bold=true'">
                            @else
                                <img class="h-8 w-8 rounded-full object-cover mr-3 border border-gray-200"
                                    src="https://ui-avatars.com/api/?name={{ urlencode($w->nama_lengkap) }}&background=random&size=64&bold=true"
                                    alt="{{ $w->nama_lengkap }}">
                            @endif
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $w->nama_lengkap }}</p>
                                <p class="text-xs text-gray-500">{{ $w->hubungan_keluarga }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-600">{{ $w->jenis_kelamin }}</td>
                    <td class="px-4 py-3 text-sm text-gray-600">{{ $w->usia }} th</td>
                    <td class="px-4 py-3 text-sm text-gray-600">{{ $w->no_hp ?? '-' }}</td>
                    <td class="px-4 py-3">
                        <span
                            class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full {{ $w->status_tinggal == 'tetap' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ ucfirst($w->status_tinggal) }}
                        </span>
                        @if($w->status_kependudukan != 'menetap')
                            <div class="mt-1">
                                <span
                                    class="inline-flex items-center px-2 py-0.5 text-xs font-medium rounded-full {{ $w->status_kependudukan == 'meninggal' ? 'bg-black text-white' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($w->status_kependudukan) }}
                                </span>
                            </div>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center justify-center space-x-2">
                            <a href="{{ route('warga.show', $w) }}" class="p-2 text-gray-500 hover:text-blue-600"
                                title="Lihat">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if(Auth::user()->canManageWarga())
                                <a href="{{ route('warga.edit', $w) }}" class="p-2 text-gray-500 hover:text-yellow-600"
                                    title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('warga.destroy', $w) }}" method="POST" class="inline"
                                    data-confirm-delete="true" data-title="Hapus Warga?"
                                    data-text="Data warga {{ $w->nama }} akan dihapus permanen.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-gray-500 hover:text-red-600" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ Auth::user()->canManageWarga() ? 8 : 7 }}"
                        class="px-4 py-8 text-center text-gray-500">
                        <i class="fas fa-users text-4xl mb-2"></i>
                        <p>Belum ada data warga</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6" id="pagination-links">
    {{ $warga->links() }}
</div>
