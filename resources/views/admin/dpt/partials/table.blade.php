<div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">NIK</th>
                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Nama Lengkap</th>
                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Jenis Kelamin</th>
                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Usia</th>
                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Alamat</th>
                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($dpt as $w)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-4 py-3 text-sm font-mono text-gray-600">
                    {{ substr($w->nik, 0, 6) . '...' . substr($w->nik, -4) }}
                </td>
                <td class="px-4 py-3 text-sm font-medium text-gray-900">
                    {{ $w->nama }}
                </td>
                <td class="px-4 py-3 text-sm text-gray-600">
                    {{ $w->jenis_kelamin == 'L' ? 'Laki-Laki' : 'Perempuan' }}
                </td>
                <td class="px-4 py-3 text-sm text-gray-900">
                    {{ $w->usia }} Tahun
                </td>
                <td class="px-4 py-3 text-sm text-gray-600">
                    {{ $w->alamat_ktp }}
                </td>
                <td class="px-4 py-3">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                        Memenuhi Syarat
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                    <p>Tidak ada data pemilih yang ditemukan.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="px-4 py-3 border-t border-gray-200">
    {{ $dpt->links() }}
</div>
