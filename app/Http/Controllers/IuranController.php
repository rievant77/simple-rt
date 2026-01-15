<?php

namespace App\Http\Controllers;

use App\Models\Iuran;
use App\Models\KartuKeluarga;
use App\Models\JenisIuran;
use App\Http\Requests\IuranStoreRequest;
use App\Http\Requests\IuranUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class IuranController extends Controller
{
    public function index(Request $request)
    {
        $bulan = (int) $request->get('bulan', Carbon::now()->month);
        $tahun = (int) $request->get('tahun', Carbon::now()->year);

        $query = Iuran::with(['kartuKeluarga.kepalaKeluarga', 'jenisIuran'])
            ->where('bulan', $bulan)
            ->where('tahun', $tahun);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('kk')) {
            $query->where('kartu_keluarga_id', $request->kk);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('kartuKeluarga.kepalaKeluarga', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%");
            });
        }

        $sort = $request->get('sort', 'status');
        $order = $request->get('order', 'asc');
        $allowedSorts = ['nominal', 'status', 'tanggal_bayar', 'created_at'];

        if (in_array($sort, $allowedSorts)) {
            $query->orderBy($sort, $order);
        } else {
            $query->orderBy('status', 'asc');
        }

        $iuran = $query->paginate(20)->withQueryString();
        $jenisIuran = JenisIuran::where('is_active', true)->get();

        $totalKK = KartuKeluarga::count();
        $lunas = Iuran::where('bulan', $bulan)->where('tahun', $tahun)->where('status', 'lunas')->count();
        $belumBayar = Iuran::where('bulan', $bulan)->where('tahun', $tahun)->where('status', 'belum_bayar')->count();
        $totalPemasukan = Iuran::where('bulan', $bulan)->where('tahun', $tahun)->where('status', 'lunas')->sum('nominal');

        return view('admin.iuran.index', compact('iuran', 'jenisIuran', 'bulan', 'tahun', 'totalKK', 'lunas', 'belumBayar', 'totalPemasukan'));
    }

    public function create(Request $request)
    {
        $kartuKeluarga = KartuKeluarga::with('kepalaKeluarga')->orderBy('no_kk')->get();
        $jenisIuran = JenisIuran::where('is_active', true)->get();
        $selectedKK = $request->get('kk');

        return view('admin.iuran.create', compact('kartuKeluarga', 'jenisIuran', 'selectedKK'));
    }

    public function store(IuranStoreRequest $request)
    {
        try {
            $validated = $request->validated();
            $validated['minggu'] = $validated['minggu'] ?? 0;

            // Check if already exists
            $exists = Iuran::where('kartu_keluarga_id', $validated['kartu_keluarga_id'])
                ->where('jenis_iuran_id', $validated['jenis_iuran_id'])
                ->where('bulan', $validated['bulan'])
                ->where('tahun', $validated['tahun'])
                ->where('minggu', $validated['minggu'])
                ->exists();

            if ($exists) {
                $msg = 'Data iuran untuk KK, bulan, tahun';
                if ($validated['minggu'] > 0) {
                    $msg .= ', dan minggu ke-' . $validated['minggu'];
                }
                $msg .= ' ini sudah ada.';
                return back()->withInput()->with('error', $msg);
            }

            if ($validated['status'] === 'lunas' && empty($validated['tanggal_bayar'])) {
                $validated['tanggal_bayar'] = Carbon::now();
            }

            Iuran::create($validated);

            return redirect()->route('iuran.index', ['bulan' => $validated['bulan'], 'tahun' => $validated['tahun']])
                ->with('success', 'Data iuran berhasil ditambahkan.');
        } catch (\Exception $e) {
            Log::error('Error storing iuran: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan data iuran.');
        }
    }

    public function edit(Iuran $iuran)
    {
        $kartuKeluarga = KartuKeluarga::with('kepalaKeluarga')->orderBy('no_kk')->get();
        $jenisIuran = JenisIuran::where('is_active', true)->get();

        return view('admin.iuran.edit', compact('iuran', 'kartuKeluarga', 'jenisIuran'));
    }

    public function update(IuranUpdateRequest $request, Iuran $iuran)
    {
        try {
            $validated = $request->validated();

            if ($validated['status'] === 'lunas' && empty($validated['tanggal_bayar'])) {
                $validated['tanggal_bayar'] = Carbon::now();
            }

            $iuran->update($validated);

            return redirect()->route('iuran.index', ['bulan' => $iuran->bulan, 'tahun' => $iuran->tahun])
                ->with('success', 'Data iuran berhasil diperbarui.');
        } catch (\Exception $e) {
            Log::error('Error updating iuran: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat memperbarui data iuran.');
        }
    }

    public function destroy(Iuran $iuran)
    {
        try {
            $bulan = $iuran->bulan;
            $tahun = $iuran->tahun;
            $iuran->delete();

            return redirect()->route('iuran.index', ['bulan' => $bulan, 'tahun' => $tahun])
                ->with('success', 'Data iuran berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('Error deleting iuran: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menghapus data iuran.');
        }
    }

    public function bulkDestroy(Request $request)
    {
        try {
            $validated = $request->validate([
                'ids' => 'required|array',
                'ids.*' => 'exists:iuran,id',
            ]);

            Iuran::whereIn('id', $validated['ids'])->delete();

            return response()->json(['success' => true, 'message' => count($validated['ids']) . ' data iuran berhasil dihapus.']);
        } catch (\Exception $e) {
            Log::error('Error bulk deleting iuran: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan saat menghapus data.'], 500);
        }
    }

    public function export(Request $request)
    {
        try {
            $bulan = $request->get('bulan');
            $tahun = $request->get('tahun', date('Y'));

            $filename = 'iuran-' . ($bulan ? sprintf('%02d-', $bulan) : '') . $tahun . '.xlsx';

            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\IuranExport($bulan, $tahun),
                $filename
            );
        } catch (\Exception $e) {
            Log::error('Error exporting iuran: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat mengekspor data.');
        }
    }
}
