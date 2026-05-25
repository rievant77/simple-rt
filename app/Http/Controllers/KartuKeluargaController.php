<?php

namespace App\Http\Controllers;

use App\Models\KartuKeluarga;
use App\Models\ActivityLog;
use App\Http\Requests\KartuKeluargaStoreRequest;
use App\Http\Requests\KartuKeluargaUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class KartuKeluargaController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', KartuKeluarga::class);

        $query = KartuKeluarga::with(['kepalaKeluarga', 'anggota']);

        // Smart Search - supports queries like "anggota 2", "rt 01", "kepala john"
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                // Parse smart search patterns
                $patterns = [
                    '/^anggota\s+(\d+)$/i' => fn($matches, $q) => $q->has('anggota', '=', (int)$matches[1]),
                    '/^anggota\s*>\s*(\d+)$/i' => fn($matches, $q) => $q->has('anggota', '>', (int)$matches[1]),
                    '/^anggota\s*<\s*(\d+)$/i' => fn($matches, $q) => $q->has('anggota', '<', (int)$matches[1]),
                    '/^anggota\s*>=\s*(\d+)$/i' => fn($matches, $q) => $q->has('anggota', '>=', (int)$matches[1]),
                    '/^anggota\s*<=\s*(\d+)$/i' => fn($matches, $q) => $q->has('anggota', '<=', (int)$matches[1]),
                    '/^rt\s+(\d+)$/i' => fn($matches, $q) => $q->where('kartu_keluarga.rt', $matches[1]),
                    '/^rw\s+(\d+)$/i' => fn($matches, $q) => $q->where('kartu_keluarga.rw', $matches[1]),
                    '/^kepala\s+(.+)$/i' => fn($matches, $q) => $q->whereHas('kepalaKeluarga', fn($k) => $k->where('nama', 'like', '%' . trim($matches[1]) . '%')),
                    '/^alamat\s+(.+)$/i' => fn($matches, $q) => $q->where('kartu_keluarga.alamat', 'like', '%' . trim($matches[1]) . '%'),
                    '/^no\s+(.+)$/i' => fn($matches, $q) => $q->where('kartu_keluarga.no_kk', 'like', '%' . trim($matches[1]) . '%'),
                ];

                $matched = false;
                foreach ($patterns as $pattern => $handler) {
                    if (preg_match($pattern, $search, $matches)) {
                        $handler($matches, $q);
                        $matched = true;
                        break;
                    }
                }

                // Default: search in common fields
                if (!$matched) {
                    $q->where('kartu_keluarga.no_kk', 'like', "%{$search}%")
                        ->orWhere('kartu_keluarga.alamat', 'like', "%{$search}%")
                        ->orWhereHas('kepalaKeluarga', function ($q2) use ($search) {
                            $q2->where('nama', 'like', "%{$search}%");
                        });
                }
            });
        }

        $sort = $request->get('sort', 'kepala_keluarga');
        $order = $request->get('order', 'asc');
        $allowedSorts = ['no_kk', 'alamat', 'rt', 'rw', 'created_at', 'kepala_keluarga'];

        if (in_array($sort, $allowedSorts)) {
            if ($sort === 'kepala_keluarga') {
                // Sort by kepala keluarga name using subquery
                $query->leftJoin('warga', function ($join) {
                    $join->on('kartu_keluarga.id', '=', 'warga.kartu_keluarga_id')
                         ->where('warga.is_kepala_keluarga', '=', true);
                })
                ->select('kartu_keluarga.*')
                ->orderBy('warga.nama_depan', $order)
                ->orderBy('warga.nama_belakang', $order);
            } else {
                $query->orderBy("kartu_keluarga.$sort", $order);
            }
        } else {
            // Default: sort by kepala keluarga name
            $query->leftJoin('warga', function ($join) {
                $join->on('kartu_keluarga.id', '=', 'warga.kartu_keluarga_id')
                     ->where('warga.is_kepala_keluarga', '=', true);
            })
            ->select('kartu_keluarga.*')
            ->orderBy('warga.nama_depan', 'asc')
            ->orderBy('warga.nama_belakang', 'asc');
        }

        $allowedPerPage = [15, 25, 50, 100];
        $perPage = (int) $request->get('per_page', 15);
        if (!in_array($perPage, $allowedPerPage, true)) {
            $perPage = 15;
        }
        $kartuKeluarga = $query->paginate($perPage)->withQueryString();

        if ($request->ajax()) {
            return view('admin.kk.partials.table', compact('kartuKeluarga'));
        }

        return view('admin.kk.index', compact('kartuKeluarga'));
    }

    public function create()
    {
        $this->authorize('create', KartuKeluarga::class);

        return view('admin.kk.create');
    }

    public function store(KartuKeluargaStoreRequest $request)
    {
        $this->authorize('create', KartuKeluarga::class);

        try {
            $kk = KartuKeluarga::create($request->validated());

            ActivityLog::logCreate($kk, "Menambahkan Kartu Keluarga: {$kk->no_kk}");

            return redirect()->route('kk.index')->with('success', 'Kartu Keluarga berhasil ditambahkan.');
        } catch (\Exception $e) {
            Log::error('Error storing KK: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan data Kartu Keluarga.');
        }
    }

    public function show(KartuKeluarga $kk)
    {
        $this->authorize('view', $kk);

        $kk->load(['anggota', 'iuran.jenisIuran']);
        return view('admin.kk.show', compact('kk'));
    }

    public function edit(KartuKeluarga $kk)
    {
        $this->authorize('update', $kk);

        return view('admin.kk.edit', compact('kk'));
    }

    public function update(KartuKeluargaUpdateRequest $request, KartuKeluarga $kk)
    {
        $this->authorize('update', $kk);

        try {
            $oldValues = $kk->toArray();
            $kk->update($request->validated());

            ActivityLog::logUpdate($kk, $oldValues, "Memperbarui Kartu Keluarga: {$kk->no_kk}");

            return redirect()->route('kk.index')->with('success', 'Kartu Keluarga berhasil diperbarui.');
        } catch (\Exception $e) {
            Log::error('Error updating KK: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat memperbarui data Kartu Keluarga.');
        }
    }

    public function destroy(KartuKeluarga $kk)
    {
        $this->authorize('delete', $kk);

        try {
            ActivityLog::logDelete($kk, "Menghapus Kartu Keluarga: {$kk->no_kk}");
            $kk->delete();

            return redirect()->route('kk.index')->with('success', 'Kartu Keluarga berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('Error deleting KK: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menghapus data Kartu Keluarga.');
        }
    }

    public function bulkDestroy(Request $request)
    {
        $this->authorize('bulkDelete', KartuKeluarga::class);

        try {
            $validated = $request->validate([
                'ids' => 'required|array',
                'ids.*' => 'exists:kartu_keluarga,id',
            ]);

            $kks = KartuKeluarga::whereIn('id', $validated['ids'])->get();
            foreach ($kks as $kk) {
                ActivityLog::logDelete($kk, "Menghapus Kartu Keluarga (bulk): {$kk->no_kk}");
                $kk->delete();
            }

            return response()->json(['success' => true, 'message' => count($validated['ids']) . ' data KK berhasil dihapus.']);
        } catch (\Exception $e) {
            Log::error('Error bulk deleting KK: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan saat menghapus data.'], 500);
        }
    }

    public function export()
    {
        $this->authorize('viewAny', KartuKeluarga::class);

        try {
            ActivityLog::log('export', 'Mengekspor data Kartu Keluarga ke Excel');

            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\KartuKeluargaExport,
                'data-kk-' . date('Y-m-d') . '.xlsx'
            );
        } catch (\Exception $e) {
            Log::error('Error exporting KK: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat mengekspor data.');
        }
    }

    public function import(Request $request)
    {
        $this->authorize('create', KartuKeluarga::class);

        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\KartuKeluargaImport(), $request->file('file'));

            ActivityLog::log('import', 'Mengimport data Kartu Keluarga dari file Excel');

            return redirect()->route('kk.index')->with('success', 'Data KK berhasil diimport.');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $errorMessages = [];
            foreach ($failures as $failure) {
                $errorMessages[] = 'Baris ' . $failure->row() . ': ' . implode(', ', $failure->errors());
            }
            return back()->with('error', 'Gagal import: ' . implode('; ', array_slice($errorMessages, 0, 3)));
        } catch (\Exception $e) {
            Log::error('Error importing KK: ' . $e->getMessage());
            return back()->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\KartuKeluargaTemplateExport(),
            'template-import-kk.xlsx'
        );
    }

    public function exportPdf()
    {
        $this->authorize('viewAny', KartuKeluarga::class);

        try {
            $kartuKeluarga = KartuKeluarga::with('anggota')
                ->orderBy('no_kk')
                ->get();

            $settings = \App\Models\Setting::getGroup('surat');

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('exports.kk-pdf', compact('kartuKeluarga', 'settings'));
            $pdf->setPaper('a4', 'landscape');

            ActivityLog::log('export', 'Mengekspor data Kartu Keluarga ke PDF');

            return $pdf->download('data-kk-' . date('Y-m-d') . '.pdf');
        } catch (\Exception $e) {
            Log::error('Error exporting KK to PDF: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat mengekspor data ke PDF.');
        }
    }
}
