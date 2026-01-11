<?php

namespace App\Http\Controllers;

use App\Models\KartuKeluarga;
use App\Models\Warga;
use Illuminate\Http\Request;

class KartuKeluargaController extends Controller
{
    public function index(Request $request)
    {
        $query = KartuKeluarga::with(['kepalaKeluarga', 'anggota']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('no_kk', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%")
                    ->orWhereHas('kepalaKeluarga', function ($q2) use ($search) {
                        $q2->where('nama', 'like', "%{$search}%");
                    });
            });
        }

        // Sorting
        $sort = $request->get('sort', 'no_kk');
        $order = $request->get('order', 'asc');
        $allowedSorts = ['no_kk', 'alamat', 'rt', 'rw', 'created_at'];

        if (in_array($sort, $allowedSorts)) {
            $query->orderBy($sort, $order);
        } else {
            $query->orderBy('no_kk', 'asc');
        }

        $kartuKeluarga = $query->paginate(15)->withQueryString();

        return view('admin.kk.index', compact('kartuKeluarga'));
    }

    public function create()
    {
        return view('admin.kk.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_kk' => 'required|string|size:16|unique:kartu_keluarga,no_kk',
            'alamat' => 'required|string|max:255',
            'rt' => 'required|string|max:3',
            'rw' => 'required|string|max:3',
            'kelurahan' => 'nullable|string|max:100',
            'kecamatan' => 'nullable|string|max:100',
            'kota' => 'nullable|string|max:100',
            'provinsi' => 'nullable|string|max:100',
        ]);

        KartuKeluarga::create($validated);

        return redirect()->route('kk.index')->with('success', 'Kartu Keluarga berhasil ditambahkan.');
    }

    public function show(KartuKeluarga $kk)
    {
        $kk->load(['anggota', 'iuran.jenisIuran']);
        return view('admin.kk.show', compact('kk'));
    }

    public function edit(KartuKeluarga $kk)
    {
        return view('admin.kk.edit', compact('kk'));
    }

    public function update(Request $request, KartuKeluarga $kk)
    {
        $validated = $request->validate([
            'no_kk' => 'required|string|size:16|unique:kartu_keluarga,no_kk,' . $kk->id,
            'alamat' => 'required|string|max:255',
            'rt' => 'required|string|max:3',
            'rw' => 'required|string|max:3',
            'kelurahan' => 'nullable|string|max:100',
            'kecamatan' => 'nullable|string|max:100',
            'kota' => 'nullable|string|max:100',
            'provinsi' => 'nullable|string|max:100',
        ]);

        $kk->update($validated);

        return redirect()->route('kk.index')->with('success', 'Kartu Keluarga berhasil diperbarui.');
    }

    public function destroy(KartuKeluarga $kk)
    {
        $kk->delete();
        return redirect()->route('kk.index')->with('success', 'Kartu Keluarga berhasil dihapus.');
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:kartu_keluarga,id',
        ]);

        KartuKeluarga::whereIn('id', $validated['ids'])->delete();

        return response()->json(['success' => true, 'message' => count($validated['ids']) . ' data KK berhasil dihapus.']);
    }

    public function export()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\KartuKeluargaExport,
            'data-kk-' . date('Y-m-d') . '.xlsx'
        );
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\KartuKeluargaImport, $request->file('file'));
            return redirect()->route('kk.index')->with('success', 'Data KK berhasil diimport.');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $errorMessages = [];
            foreach ($failures as $failure) {
                $errorMessages[] = 'Baris ' . $failure->row() . ': ' . implode(', ', $failure->errors());
            }
            return back()->with('error', 'Gagal import: ' . implode('; ', array_slice($errorMessages, 0, 3)));
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        $headers = ['no_kk', 'alamat', 'rt', 'rw', 'kelurahan', 'kecamatan', 'kota'];

        $callback = function () use ($headers) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $headers);
            fputcsv($file, ['3201010101000001', 'Jl. Contoh No. 1', '05', '02', 'Kelurahan Contoh', 'Kecamatan Contoh', 'Kota Contoh']);
            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template-import-kk.csv"',
        ]);
    }
}
