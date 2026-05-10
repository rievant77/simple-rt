<table class="w-full min-w-[800px]">
    <thead class="bg-gray-50">
        <tr>
            @if(Auth::user()->canManageWarga())
            <th class="px-4 py-3 w-10 no-sort">
                <input type="checkbox" @click="toggleAll()" :checked="allSelected"
                       class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
            </th>
            @endif
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase w-44">
                <a href="javascript:void(0)" @click="sort('no_kk')" class="flex items-center hover:text-blue-600">
                    No. KK 
                    <template x-if="sortField === 'no_kk'">
                        <i :class="sortOrder === 'asc' ? 'fas fa-sort-up' : 'fas fa-sort-down'" class="ml-1 text-blue-600"></i>
                    </template>
                    <template x-if="sortField !== 'no_kk'">
                        <i class="fas fa-sort ml-1 text-gray-300"></i>
                    </template>
                </a>
            </th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                <a href="javascript:void(0)" @click="sort('kepala_keluarga')" class="flex items-center hover:text-blue-600">
                    Kepala Keluarga
                    <template x-if="sortField === 'kepala_keluarga'">
                        <i :class="sortOrder === 'asc' ? 'fas fa-sort-up' : 'fas fa-sort-down'" class="ml-1 text-blue-600"></i>
                    </template>
                    <template x-if="sortField !== 'kepala_keluarga'">
                        <i class="fas fa-sort ml-1 text-gray-300"></i>
                    </template>
                </a>
            </th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                <a href="javascript:void(0)" @click="sort('alamat')" class="flex items-center hover:text-blue-600">
                    Alamat
                    <template x-if="sortField === 'alamat'">
                        <i :class="sortOrder === 'asc' ? 'fas fa-sort-up' : 'fas fa-sort-down'" class="ml-1 text-blue-600"></i>
                    </template>
                    <template x-if="sortField !== 'alamat'">
                        <i class="fas fa-sort ml-1 text-gray-300"></i>
                    </template>
                </a>
            </th>
            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase w-24">
                <a href="javascript:void(0)" @click="sort('rt')" class="flex items-center justify-center hover:text-blue-600">
                    RT/RW
                    <template x-if="sortField === 'rt'">
                        <i :class="sortOrder === 'asc' ? 'fas fa-sort-up' : 'fas fa-sort-down'" class="ml-1 text-blue-600"></i>
                    </template>
                    <template x-if="sortField !== 'rt'">
                        <i class="fas fa-sort ml-1 text-gray-300"></i>
                    </template>
                </a>
            </th>
            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase w-28">Anggota</th>
            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase no-sort w-32">Aksi</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-gray-200">
        @forelse($kartuKeluarga as $kk)
        <tr class="hover:bg-gray-50 cursor-pointer"
            @if(Auth::user()->canManageWarga())
            @dblclick="toggleItem({{ $kk->id }})"
            @endif
            :class="{ 'bg-blue-50': selectedIds.includes({{ $kk->id }}) }">
            @if(Auth::user()->canManageWarga())
            <td class="px-4 py-3">
                <input type="checkbox" :checked="selectedIds.includes({{ $kk->id }})"
                       @click.stop="toggleItem({{ $kk->id }})"
                       class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
            </td>
            @endif
            <td class="px-4 py-3">
                <p class="text-sm font-mono font-medium text-gray-900">{{ $kk->no_kk }}</p>
            </td>
            <td class="px-4 py-3">
                <div class="flex items-center">
                    <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center text-blue-600 mr-3">
                        <i class="fas fa-home text-sm"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">{{ $kk->kepalaKeluarga->nama ?? 'Belum ada' }}</p>
                        @if($kk->kepalaKeluarga)
                        <p class="text-xs text-gray-500">{{ $kk->kepalaKeluarga->no_hp ?? '-' }}</p>
                        @endif
                    </div>
                </div>
            </td>
            <td class="px-4 py-3">
                <p class="text-sm text-gray-600 line-clamp-2">{{ $kk->alamat }}</p>
            </td>
            <td class="px-4 py-3 text-center">
                <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800">
                    {{ $kk->rt }}/{{ $kk->rw }}
                </span>
            </td>
            <td class="px-4 py-3 text-center">
                <span class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                    <i class="fas fa-users mr-1 text-[10px]"></i>
                    {{ $kk->anggota->count() }}
                </span>
            </td>
            <td class="px-4 py-3">
                <div class="flex items-center justify-center space-x-2">
                    <a href="{{ route('kk.show', $kk) }}" class="p-2 text-gray-500 hover:text-blue-600" title="Lihat">
                        <i class="fas fa-eye"></i>
                    </a>
                    @if(Auth::user()->canManageWarga())
                    <a href="{{ route('kk.edit', $kk) }}" class="p-2 text-gray-500 hover:text-yellow-600" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('kk.destroy', $kk) }}" method="POST" class="inline"
                          data-confirm-delete="true"
                          data-title="Hapus Kartu Keluarga?"
                          data-text="KK No {{ $kk->no_kk }} beserta seluruh anggota keluarga akan dihapus permanen.">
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
            <td colspan="{{ Auth::user()->canManageWarga() ? 7 : 6 }}" class="px-4 py-8 text-center text-gray-500">
                <i class="fas fa-folder-open text-4xl mb-2"></i>
                <p>Tidak ada data yang ditemukan</p>
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

<div class="mt-4 px-4">
    {{ $kartuKeluarga->links() }}
</div>

<!-- Page data for Alpine -->
<div id="page-ids" data-ids="{{ json_encode($kartuKeluarga->pluck('id')) }}" style="display: none;"></div>
