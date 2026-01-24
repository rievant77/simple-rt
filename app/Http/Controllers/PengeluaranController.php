<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use App\Models\ActivityLog;
use App\Http\Requests\PengeluaranStoreRequest;
use App\Http\Requests\PengeluaranUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class PengeluaranController extends Controller
{
    public function index(Request $request)
    {
        $bulan = (int) $request->get('bulan', Carbon::now()->month);
        $tahun = (int) $request->get('tahun', Carbon::now()->year);

        $query = Pengeluaran::with('user')->orderBy('tanggal', 'desc');

        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal', $bulan);
        }

        if ($request->filled('tahun')) {
            $query->whereYear('tanggal', $tahun);
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $perPage = $request->get('per_page', 15);
        $pengeluaran = $query->paginate($perPage)->withQueryString();
        $totalPengeluaran = $query->sum('nominal');

        return view('admin.pengeluaran.index', compact('pengeluaran', 'bulan', 'tahun', 'totalPengeluaran'));
    }

    public function create()
    {
        return view('admin.pengeluaran.create');
    }

    public function store(PengeluaranStoreRequest $request)
    {
        try {
            $validated = $request->validated();
            $validated['user_id'] = auth()->id();

            if ($request->hasFile('bukti_foto')) {
                $file = $request->file('bukti_foto');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/bukti_pengeluaran'), $filename);
                $validated['bukti_foto'] = 'uploads/bukti_pengeluaran/' . $filename;
            }

            $pengeluaran = Pengeluaran::create($validated);

            ActivityLog::logCreate($pengeluaran, "Menambahkan pengeluaran: {$validated['judul']}");

            return redirect()->route('pengeluaran.index')->with('success', 'Data pengeluaran berhasil disimpan.');
        } catch (\Exception $e) {
            Log::error('Error storing pengeluaran: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan data pengeluaran.');
        }
    }

    public function edit(Pengeluaran $pengeluaran)
    {
        return view('admin.pengeluaran.edit', compact('pengeluaran'));
    }

    public function show(Pengeluaran $pengeluaran)
    {
        return view('admin.pengeluaran.show', compact('pengeluaran'));
    }

    public function update(PengeluaranUpdateRequest $request, Pengeluaran $pengeluaran)
    {
        try {
            $oldValues = $pengeluaran->toArray();
            $validated = $request->validated();

            if ($request->hasFile('bukti_foto')) {
                if ($pengeluaran->bukti_foto && file_exists(public_path($pengeluaran->bukti_foto))) {
                    unlink(public_path($pengeluaran->bukti_foto));
                }

                $file = $request->file('bukti_foto');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/bukti_pengeluaran'), $filename);
                $validated['bukti_foto'] = 'uploads/bukti_pengeluaran/' . $filename;
            }

            $pengeluaran->update($validated);

            ActivityLog::logUpdate($pengeluaran, $oldValues, "Memperbarui pengeluaran: {$pengeluaran->judul}");

            return redirect()->route('pengeluaran.index')->with('success', 'Data pengeluaran berhasil diperbarui.');
        } catch (\Exception $e) {
            Log::error('Error updating pengeluaran: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat memperbarui data pengeluaran.');
        }
    }

    public function destroy(Pengeluaran $pengeluaran)
    {
        try {
            if ($pengeluaran->bukti_foto && file_exists(public_path($pengeluaran->bukti_foto))) {
                unlink(public_path($pengeluaran->bukti_foto));
            }

            ActivityLog::logDelete($pengeluaran, "Menghapus pengeluaran: {$pengeluaran->judul}");
            $pengeluaran->delete();

            return redirect()->route('pengeluaran.index')->with('success', 'Data pengeluaran berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('Error deleting pengeluaran: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menghapus data pengeluaran.');
        }
    }

    public function bulkDestroy(Request $request)
    {
        try {
            $validated = $request->validate([
                'ids' => 'required|array',
                'ids.*' => 'exists:pengeluaran,id',
            ]);

            $pengeluarans = Pengeluaran::whereIn('id', $validated['ids'])->get();
            foreach ($pengeluarans as $pengeluaran) {
                if ($pengeluaran->bukti_foto && file_exists(public_path($pengeluaran->bukti_foto))) {
                    unlink(public_path($pengeluaran->bukti_foto));
                }
                ActivityLog::logDelete($pengeluaran, "Menghapus pengeluaran (bulk): {$pengeluaran->judul}");
                $pengeluaran->delete();
            }

            return response()->json(['success' => true, 'message' => count($validated['ids']) . ' data pengeluaran berhasil dihapus.']);
        } catch (\Exception $e) {
            Log::error('Error bulk deleting pengeluaran: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan saat menghapus data.'], 500);
        }
    }

    public function export(Request $request)
    {
        try {
            $bulan = $request->get('bulan');
            $tahun = $request->get('tahun', date('Y'));

            $filename = 'pengeluaran-' . ($bulan ? sprintf('%02d-', $bulan) : '') . $tahun . '.xlsx';

            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\PengeluaranExport($bulan, $tahun),
                $filename
            );
        } catch (\Exception $e) {
            Log::error('Error exporting pengeluaran: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat mengekspor data.');
        }
    }
}
