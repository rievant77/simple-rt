<?php

namespace App\Http\Controllers;

use App\Models\Bantuan;
use App\Models\Warga;
use App\Http\Requests\BantuanStoreRequest;
use App\Http\Requests\BantuanUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BantuanController extends Controller
{
    public function index(Request $request)
    {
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
        $jenisBantuan = \App\Models\JenisBantuan::orderBy('nama')->get();
        return view('admin.bantuan.create', compact('warga', 'jenisBantuan'));
    }

    public function store(BantuanStoreRequest $request)
    {
        try {
            Bantuan::create($request->validated());
            return redirect()->route('bantuan.index')->with('success', 'Data bantuan berhasil dicatat.');
        } catch (\Exception $e) {
            Log::error('Error storing bantuan: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan data bantuan.');
        }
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

    public function update(BantuanUpdateRequest $request, Bantuan $bantuan)
    {
        try {
            $bantuan->update($request->validated());
            return redirect()->route('bantuan.index')->with('success', 'Data bantuan berhasil diperbarui.');
        } catch (\Exception $e) {
            Log::error('Error updating bantuan: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat memperbarui data bantuan.');
        }
    }

    public function destroy(Bantuan $bantuan)
    {
        try {
            $bantuan->delete();
            return redirect()->route('bantuan.index')->with('success', 'Data bantuan dihapus.');
        } catch (\Exception $e) {
            Log::error('Error deleting bantuan: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menghapus data bantuan.');
        }
    }

    public function export(Request $request)
    {
        try {
            $tahun = $request->get('tahun', date('Y'));

            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\BantuanExport($tahun),
                'data-bantuan-' . $tahun . '.xlsx'
            );
        } catch (\Exception $e) {
            Log::error('Error exporting bantuan: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat mengekspor data.');
        }
    }

    public function bulkDestroy(Request $request)
    {
        try {
            $validated = $request->validate([
                'ids' => 'required|array',
                'ids.*' => 'exists:bantuan,id'
            ]);

            Bantuan::whereIn('id', $validated['ids'])->delete();

            return response()->json([
                'success' => true,
                'message' => count($validated['ids']) . ' data berhasil dihapus.'
            ]);
        } catch (\Exception $e) {
            Log::error('Error bulk deleting bantuan: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan saat menghapus data.'], 500);
        }
    }
}
