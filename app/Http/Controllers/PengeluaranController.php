<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class PengeluaranController extends Controller
{
    public function index(Request $request)
    {
        $bulan = (int) $request->get('bulan', Carbon::now()->month);
        $tahun = (int) $request->get('tahun', Carbon::now()->year);

        $query = Pengeluaran::with('user')
            ->orderBy('tanggal', 'desc');

        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal', $bulan);
        }

        if ($request->filled('tahun')) {
            $query->whereYear('tanggal', $tahun);
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $pengeluaran = $query->paginate(15)->withQueryString();

        $totalPengeluaran = $query->sum('nominal');

        return view('admin.pengeluaran.index', compact('pengeluaran', 'bulan', 'tahun', 'totalPengeluaran'));
    }

    public function create()
    {
        return view('admin.pengeluaran.create');
    }

    public function store(Request $request)
    {
        $request->merge([
            'nominal' => $this->normalizeCurrency($request->nominal),
        ]);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'kategori' => 'required|string',
            'nominal' => 'required|numeric|min:0',
            'tanggal' => 'required|date',
            'bukti_foto' => 'nullable|image|max:2048', // Max 2MB
        ]);

        $validated['user_id'] = auth()->id();

        if ($request->hasFile('bukti_foto')) {
            $file = $request->file('bukti_foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/bukti_pengeluaran'), $filename);
            $validated['bukti_foto'] = 'uploads/bukti_pengeluaran/' . $filename;
        }

        Pengeluaran::create($validated);

        return redirect()->route('pengeluaran.index')->with('success', 'Data pengeluaran berhasil disimpan.');
    }

    public function edit(Pengeluaran $pengeluaran)
    {
        return view('admin.pengeluaran.edit', compact('pengeluaran'));
    }

    public function show(Pengeluaran $pengeluaran)
    {
        return view('admin.pengeluaran.show', compact('pengeluaran'));
    }

    public function update(Request $request, Pengeluaran $pengeluaran)
    {
        $request->merge([
            'nominal' => $this->normalizeCurrency($request->nominal),
        ]);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'kategori' => 'required|string',
            'nominal' => 'required|numeric|min:0',
            'tanggal' => 'required|date',
            'bukti_foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('bukti_foto')) {
            // Delete old file
            if ($pengeluaran->bukti_foto && file_exists(public_path($pengeluaran->bukti_foto))) {
                unlink(public_path($pengeluaran->bukti_foto));
            }

            $file = $request->file('bukti_foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/bukti_pengeluaran'), $filename);
            $validated['bukti_foto'] = 'uploads/bukti_pengeluaran/' . $filename;
        }

        $pengeluaran->update($validated);

        return redirect()->route('pengeluaran.index')->with('success', 'Data pengeluaran berhasil diperbarui.');
    }

    public function destroy(Pengeluaran $pengeluaran)
    {
        if ($pengeluaran->bukti_foto && file_exists(public_path($pengeluaran->bukti_foto))) {
            unlink(public_path($pengeluaran->bukti_foto));
        }

        $pengeluaran->delete();

        return redirect()->route('pengeluaran.index')->with('success', 'Data pengeluaran berhasil dihapus.');
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:pengeluaran,id',
        ]);

        $pengeluarans = Pengeluaran::whereIn('id', $validated['ids'])->get();
        foreach ($pengeluarans as $pengeluaran) {
            if ($pengeluaran->bukti_foto && file_exists(public_path($pengeluaran->bukti_foto))) {
                unlink(public_path($pengeluaran->bukti_foto));
            }
            $pengeluaran->delete();
        }

        return response()->json(['success' => true, 'message' => count($validated['ids']) . ' data pengeluaran berhasil dihapus.']);
    }

    public function export(Request $request)
    {
        $bulan = $request->get('bulan');
        $tahun = $request->get('tahun', date('Y'));

        $filename = 'pengeluaran-' . ($bulan ? sprintf('%02d-', $bulan) : '') . $tahun . '.xlsx';

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\PengeluaranExport($bulan, $tahun),
            $filename
        );
    }
}
