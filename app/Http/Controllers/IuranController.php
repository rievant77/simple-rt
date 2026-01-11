<?php

namespace App\Http\Controllers;

use App\Models\Iuran;
use App\Models\KartuKeluarga;
use App\Models\JenisIuran;
use Illuminate\Http\Request;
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

        // Search by Warga Name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('kartuKeluarga.kepalaKeluarga', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%");
            });
        }

        // Sorting
        $sort = $request->get('sort', 'status'); // Default sort by status as before
        $order = $request->get('order', 'asc');
        $allowedSorts = ['nominal', 'status', 'tanggal_bayar', 'created_at'];

        if (in_array($sort, $allowedSorts)) {
            $query->orderBy($sort, $order);
        } else {
            $query->orderBy('status', 'asc');
        }

        $iuran = $query->paginate(20)->withQueryString();

        $jenisIuran = JenisIuran::where('is_active', true)->get();

        // Summary stats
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

    public function store(Request $request)
    {
        $request->merge([
            'nominal' => $this->normalizeCurrency($request->nominal),
        ]);

        $validated = $request->validate([
            'kartu_keluarga_id' => 'required|exists:kartu_keluarga,id',
            'jenis_iuran_id' => 'required|exists:jenis_iuran,id',
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2020|max:2100',
            'minggu' => 'nullable|integer|min:0|max:5',
            'nominal' => 'required|numeric|min:0',
            'status' => 'required|in:lunas,belum_bayar',
            'tanggal_bayar' => 'nullable|date',
            'catatan' => 'nullable|string|max:255',
        ]);

        // Default minggu to 0 if not present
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
            return back()->with('error', $msg);
        }

        if ($validated['status'] === 'lunas' && empty($validated['tanggal_bayar'])) {
            $validated['tanggal_bayar'] = Carbon::now();
        }

        Iuran::create($validated);

        return redirect()->route('iuran.index', ['bulan' => $validated['bulan'], 'tahun' => $validated['tahun']])
            ->with('success', 'Data iuran berhasil ditambahkan.');
    }

    public function edit(Iuran $iuran)
    {
        $kartuKeluarga = KartuKeluarga::with('kepalaKeluarga')->orderBy('no_kk')->get();
        $jenisIuran = JenisIuran::where('is_active', true)->get();

        return view('admin.iuran.edit', compact('iuran', 'kartuKeluarga', 'jenisIuran'));
    }

    public function update(Request $request, Iuran $iuran)
    {
        $request->merge([
            'nominal' => $this->normalizeCurrency($request->nominal),
        ]);

        $validated = $request->validate([
            'nominal' => 'required|numeric|min:0',
            'status' => 'required|in:lunas,belum_bayar',
            'tanggal_bayar' => 'nullable|date',
            'catatan' => 'nullable|string|max:255',
        ]);

        if ($validated['status'] === 'lunas' && empty($validated['tanggal_bayar'])) {
            $validated['tanggal_bayar'] = Carbon::now();
        }

        $iuran->update($validated);

        return redirect()->route('iuran.index', ['bulan' => $iuran->bulan, 'tahun' => $iuran->tahun])
            ->with('success', 'Data iuran berhasil diperbarui.');
    }

    public function destroy(Iuran $iuran)
    {
        $bulan = $iuran->bulan;
        $tahun = $iuran->tahun;
        $iuran->delete();

        return redirect()->route('iuran.index', ['bulan' => $bulan, 'tahun' => $tahun])
            ->with('success', 'Data iuran berhasil dihapus.');
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:iuran,id',
        ]);

        Iuran::whereIn('id', $validated['ids'])->delete();

        return response()->json(['success' => true, 'message' => count($validated['ids']) . ' data iuran berhasil dihapus.']);
    }

    public function export(Request $request)
    {
        $bulan = $request->get('bulan');
        $tahun = $request->get('tahun', date('Y'));

        $filename = 'iuran-' . ($bulan ? sprintf('%02d-', $bulan) : '') . $tahun . '.xlsx';

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\IuranExport($bulan, $tahun),
            $filename
        );
    }
}
