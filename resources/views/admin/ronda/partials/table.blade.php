<div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Nama Jadwal</th>
                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Periode</th>
                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Waktu</th>
                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Anggota</th>
                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($jadwal as $item)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3">
                        <div class="font-medium text-gray-900">{{ $item->nama }}</div>
                        @if ($item->lokasi)
                            <div class="text-xs text-gray-500">
                                <i class="fas fa-map-marker-alt mr-1"></i> {{ $item->lokasi }}
                            </div>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-600">
                        {{ $item->periode_mulai->format('d M Y') }}
                        @if ($item->periode_selesai)
                            - {{ $item->periode_selesai->format('d M Y') }}
                        @endif
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-600">
                        {{ \Carbon\Carbon::parse($item->waktu_mulai)->format('H:i') }} -
                        {{ \Carbon\Carbon::parse($item->waktu_selesai)->format('H:i') }}
                    </td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            {{ $item->anggota_count }} orang
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        @if ($item->is_active)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-1"></i> Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                <i class="fas fa-times-circle mr-1"></i> Tidak Aktif
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-sm">
                        <div class="flex items-center justify-center space-x-1">
                            <a href="{{ route('ronda.show', $item) }}"
                                class="p-2 text-blue-600 hover:text-blue-700" title="Lihat">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('ronda.print', $item) }}" target="_blank"
                                class="p-2 text-red-600 hover:text-red-700" title="Cetak PDF">
                                <i class="fas fa-file-pdf"></i>
                            </a>
                            @if (Auth::user()->canManageRonda())
                                <a href="{{ route('ronda.edit', $item) }}"
                                    class="p-2 text-yellow-600 hover:text-yellow-700" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('ronda.destroy', $item) }}" method="POST"
                                    class="inline" data-confirm-delete="true">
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
                    <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                        <i class="fas fa-shield-alt text-3xl mb-3 text-gray-300"></i>
                        <p>Tidak ada data yang ditemukan</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="px-4 py-3 border-t border-gray-200">
    {{ $jadwal->links() }}
</div>
