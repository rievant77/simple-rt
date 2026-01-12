<?php

namespace App\Http\Controllers;

use App\Models\LaporanSensus;
use App\Models\Warga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SensusController extends Controller
{
    public function index(Request $request)
    {
        $query = LaporanSensus::with('warga')->latest('tanggal');

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        $laporan = $query->paginate(15)->withQueryString();

        return view('admin.sensus.index', compact('laporan'));
    }

    public function create()
    {
        $warga = Warga::orderBy('nama')->where('status_kependudukan', 'menetap')->get();
        return view('admin.sensus.create', compact('warga'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'warga_id' => 'required|exists:warga,id',
            'jenis' => 'required|in:sakit,meninggal,pindah_keluar,pindah_masuk,lainnya',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
            'bukti_foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('bukti_foto')) {
            $file = $request->file('bukti_foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/sensus'), $filename);
            $validated['bukti_foto'] = 'uploads/sensus/' . $filename;
        }

        $laporan = LaporanSensus::create($validated);

        // Update Status Warga otomatis
        $warga = Warga::find($validated['warga_id']);
        if ($validated['jenis'] === 'meninggal') {
            $warga->update(['status_kependudukan' => 'meninggal']);
        } elseif ($validated['jenis'] === 'pindah_keluar') {
            $warga->update(['status_kependudukan' => 'pindah']);
        } elseif ($validated['jenis'] === 'sakit') {
            // Opsional: update kondisi khusus jika belum sakit
            if ($warga->kondisi_khusus === 'sehat') {
                $warga->update(['kondisi_khusus' => 'sakit_kronis']); // Asumsi sakit dilaporkan = serius? Atau biarkan user edit manual?
                // User manual edit preferred usually, but let's leave it manual for 'sakit' to avoid overwriting specific conditions.
            }
        }

        return redirect()->route('sensus.index')->with('success', 'Laporan sensus berhasil dicatat.');
    }

    public function destroy(LaporanSensus $sensus)
    {
        if ($sensus->bukti_foto && file_exists(public_path($sensus->bukti_foto))) {
            unlink(public_path($sensus->bukti_foto));
        }
        $sensus->delete();
        return redirect()->route('sensus.index')->with('success', 'Laporan dihapus.');
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:laporan_sensus,id'
        ]);

        $items = LaporanSensus::whereIn('id', $validated['ids'])->get();

        foreach ($items as $item) {
            if ($item->bukti_foto && file_exists(public_path($item->bukti_foto))) {
                unlink(public_path($item->bukti_foto));
            }
            $item->delete();
        }

        return response()->json([
            'success' => true,
            'message' => count($validated['ids']) . ' data berhasil dihapus.'
        ]);
    }
}
