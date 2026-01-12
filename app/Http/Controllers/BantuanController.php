<?php

namespace App\Http\Controllers;

use App\Models\Bantuan;
use App\Models\Warga;
use Illuminate\Http\Request;

class BantuanController extends Controller
{
    public function index(Request $request)
    {
        // Use created_at or tahun_mulai for sorting since tanggal_pemberian doesn't exist
        $query = Bantuan::with('warga')->orderBy('created_at', 'desc');

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        if ($request->filled('tahun')) {
            $query->where('tahun_mulai', $request->tahun);
        }

        $bantuan = $query->paginate(20)->withQueryString();

        return view('admin.bantuan.index', compact('bantuan'));
    }

    public function create()
    {
        $warga = Warga::orderBy('nama')->get();
        // Fetch types from Master Data
        $jenisBantuan = \App\Models\JenisBantuan::orderBy('nama')->get();
        return view('admin.bantuan.create', compact('warga', 'jenisBantuan'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'nominal' => $this->normalizeCurrency($request->nominal),
        ]);

        $validated = $request->validate([
            'warga_id' => 'required|exists:warga,id',
            // Validation now checks against jenis_bantuan table string name
            'jenis' => 'required|exists:jenis_bantuan,nama',
            'nominal' => 'nullable|numeric|min:0',
            'bulan_mulai' => 'required|integer|min:1|max:12',
            'tahun_mulai' => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'bulan_selesai' => 'nullable|integer|min:1|max:12',
            'tahun_selesai' => 'nullable|integer|min:2000|max:' . (date('Y') + 5),
            'status' => 'required|in:aktif,nonaktif',
            'catatan' => 'nullable|string',
        ]);

        // Remove jenis_lainnya logic as user can now add any type via Master Data

        Bantuan::create($validated);

        return redirect()->route('bantuan.index')->with('success', 'Data bantuan berhasil dicatat.');
    }

    public function show(Bantuan $bantuan)
    {
        return view('admin.bantuan.show', compact('bantuan'));
    }

    public function edit(Bantuan $bantuan)
    {
        $warga = Warga::orderBy('nama')->get();
        $jenisBantuan = \App\Models\JenisBantuan::orderBy('nama')->get();
        return view('admin.bantuan.edit', compact('bantuan', 'warga', 'jenisBantuan'));
    }

    public function update(Request $request, Bantuan $bantuan)
    {
        $request->merge([
            'nominal' => $this->normalizeCurrency($request->nominal),
        ]);

        $validated = $request->validate([
            'jenis' => 'required|exists:jenis_bantuan,nama',
            'nominal' => 'nullable|numeric|min:0',
            'bulan_mulai' => 'required|integer|min:1|max:12',
            'tahun_mulai' => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'bulan_selesai' => 'nullable|integer|min:1|max:12',
            'tahun_selesai' => 'nullable|integer|min:2000|max:' . (date('Y') + 5),
            'status' => 'required|in:aktif,nonaktif',
            'catatan' => 'nullable|string',
        ]);

        $bantuan->update($validated);

        return redirect()->route('bantuan.index')->with('success', 'Data bantuan berhasil diperbarui.');
    }

    public function destroy(Bantuan $bantuan)
    {
        $bantuan->delete();
        return redirect()->route('bantuan.index')->with('success', 'Data bantuan dihapus.');
    }

    public function export(Request $request)
    {
        $tahun = $request->get('tahun', date('Y'));

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\BantuanExport($tahun),
            'data-bantuan-' . $tahun . '.xlsx'
        );
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:bantuan,id'
        ]);

        Bantuan::whereIn('id', $validated['ids'])->delete();

        return response()->json([
            'success' => true,
            'message' => count($validated['ids']) . ' data berhasil dihapus.'
        ]);
    }
}
