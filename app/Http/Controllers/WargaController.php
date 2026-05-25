<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use App\Models\KartuKeluarga;
use App\Models\ActivityLog;
use App\Http\Requests\WargaStoreRequest;
use App\Http\Requests\WargaUpdateRequest;
use App\Services\WargaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WargaController extends Controller
{
    public function __construct(
        protected WargaService $wargaService
    ) {}

    public function index(Request $request)
    {
        $this->authorize('viewAny', Warga::class);

        $query = Warga::with('kartuKeluarga');

        // Smart Search - supports queries like "usia 63", "nama john", "hp 081234"
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                // Parse smart search patterns
                $patterns = [
                    '/^usia\s+(\d+)$/i' => fn($matches, $q) => $q->whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) = ?', [$matches[1]]),
                    '/^usia\s*>\s*(\d+)$/i' => fn($matches, $q) => $q->whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) > ?', [$matches[1]]),
                    '/^usia\s*<\s*(\d+)$/i' => fn($matches, $q) => $q->whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) < ?', [$matches[1]]),
                    '/^usia\s*>=\s*(\d+)$/i' => fn($matches, $q) => $q->whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) >= ?', [$matches[1]]),
                    '/^usia\s*<=\s*(\d+)$/i' => fn($matches, $q) => $q->whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) <= ?', [$matches[1]]),
                    '/^nama\s+(.+)$/i' => fn($matches, $q) => $q->where(function($sub) use ($matches) {
                        $sub->where('nama_depan', 'like', '%' . trim($matches[1]) . '%')
                            ->orWhere('nama_belakang', 'like', '%' . trim($matches[1]) . '%')
                            ->orWhere('nama', 'like', '%' . trim($matches[1]) . '%');
                    }),
                    '/^nik\s+(.+)$/i' => fn($matches, $q) => $q->where('nik', 'like', '%' . trim($matches[1]) . '%'),
                    '/^hp\s+(.+)$/i' => fn($matches, $q) => $q->where('no_hp', 'like', '%' . trim($matches[1]) . '%'),
                    '/^alamat\s+(.+)$/i' => fn($matches, $q) => $q->whereHas('kartuKeluarga', fn($k) => $k->where('alamat', 'like', '%' . trim($matches[1]) . '%')),
                    '/^status\s+(tetap|kontrak)$/i' => fn($matches, $q) => $q->where('status_tinggal', strtolower($matches[1])),
                    '/^jk\s+(l|p|laki|perempuan)$/i' => fn($matches, $q) => $q->where('jenis_kelamin', strtoupper(substr($matches[1], 0, 1))),
                    '/^kk\s+(.+)$/i' => fn($matches, $q) => $q->whereHas('kartuKeluarga', fn($k) => $k->where('no_kk', 'like', '%' . trim($matches[1]) . '%')),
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
                    $q->where('nik', 'like', "%{$search}%")
                        ->orWhere('nama_depan', 'like', "%{$search}%")
                        ->orWhere('nama_belakang', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%")
                        ->orWhere('no_hp', 'like', "%{$search}%");
                }
            });
        }

        // Filter by status tinggal
        if ($request->filled('status_tinggal')) {
            $query->where('status_tinggal', $request->status_tinggal);
        }

        // Filter by jenis kelamin
        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        // Sorting
        $sort = $request->get('sort', 'nama');
        $order = $request->get('order', 'asc');
        $allowedSorts = ['nik', 'nama', 'nama_depan', 'nama_belakang', 'jenis_kelamin', 'usia', 'status_tinggal', 'created_at'];

        if (in_array($sort, $allowedSorts)) {
            if ($sort === 'usia') {
                $dateOrder = $order === 'asc' ? 'desc' : 'asc';
                $query->orderBy('tanggal_lahir', $dateOrder);
            } elseif ($sort === 'nama') {
                // Sort by nama_depan, then nama_belakang for full name sorting
                $query->orderBy('nama_depan', $order)->orderBy('nama_belakang', $order);
            } else {
                $query->orderBy($sort, $order);
            }
        } else {
            $query->orderBy('nama_depan', 'asc')->orderBy('nama_belakang', 'asc');
        }

        $allowedPerPage = [15, 25, 50, 100];
        $perPage = (int) $request->get('per_page', 15);
        if (!in_array($perPage, $allowedPerPage, true)) {
            $perPage = 15;
        }
        $warga = $query->paginate($perPage)->withQueryString();

        if ($request->ajax()) {
            return view('admin.warga.partials.table', compact('warga'));
        }

        return view('admin.warga.index', compact('warga'));
    }

    public function create()
    {
        $this->authorize('create', Warga::class);

        $kartuKeluarga = KartuKeluarga::orderBy('no_kk')->get();
        return view('admin.warga.create', compact('kartuKeluarga'));
    }

    public function store(WargaStoreRequest $request)
    {
        $this->authorize('create', Warga::class);

        try {
            $validated = $request->validated();
            $photo = $request->filled('foto') && str_starts_with($request->foto, 'data:image')
                ? $request->foto
                : ($request->hasFile('foto') ? $request->file('foto') : null);

            // Remove foto from validated if it's base64 (handled by service)
            if (isset($validated['foto']) && str_starts_with($validated['foto'], 'data:image')) {
                unset($validated['foto']);
            }

            $this->wargaService->create($validated, $photo);

            return redirect()->route('warga.index')->with('success', 'Data warga berhasil ditambahkan.');
        } catch (\Exception $e) {
            Log::error('Error storing warga: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan data warga.');
        }
    }

    public function show(Warga $warga)
    {
        $this->authorize('view', $warga);

        $warga->load(['kartuKeluarga', 'bantuan', 'surat']);
        return view('admin.warga.show', compact('warga'));
    }

    public function edit(Warga $warga)
    {
        $this->authorize('update', $warga);

        $kartuKeluarga = KartuKeluarga::orderBy('no_kk')->get();
        return view('admin.warga.edit', compact('warga', 'kartuKeluarga'));
    }

    public function update(WargaUpdateRequest $request, Warga $warga)
    {
        $this->authorize('update', $warga);

        try {
            $validated = $request->validated();
            $photo = $request->filled('foto') && str_starts_with($request->foto, 'data:image')
                ? $request->foto
                : ($request->hasFile('foto') ? $request->file('foto') : null);

            // Remove foto from validated if it's base64 (handled by service)
            if (isset($validated['foto']) && str_starts_with($validated['foto'], 'data:image')) {
                unset($validated['foto']);
            }

            $this->wargaService->update($warga, $validated, $photo);

            return redirect()->route('warga.index')->with('success', 'Data warga berhasil diperbarui.');
        } catch (\Exception $e) {
            Log::error('Error updating warga: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat memperbarui data warga.');
        }
    }

    public function destroy(Warga $warga)
    {
        $this->authorize('delete', $warga);

        try {
            $this->wargaService->delete($warga);

            return redirect()->route('warga.index')->with('success', 'Data warga berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('Error deleting warga: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menghapus data warga.');
        }
    }

    public function bulkDestroy(Request $request)
    {
        $this->authorize('bulkDelete', Warga::class);

        try {
            $validated = $request->validate([
                'ids' => 'required|array',
                'ids.*' => 'exists:warga,id',
            ]);

            $count = $this->wargaService->bulkDelete($validated['ids']);

            return response()->json(['success' => true, 'message' => $count . ' data warga berhasil dihapus.']);
        } catch (\Exception $e) {
            Log::error('Error bulk deleting warga: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan saat menghapus data.'], 500);
        }
    }

    public function export()
    {
        $this->authorize('export', Warga::class);

        try {
            return $this->wargaService->exportToExcel();
        } catch (\Exception $e) {
            Log::error('Error exporting warga: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat mengekspor data.');
        }
    }

    public function import(Request $request)
    {
        $this->authorize('import', Warga::class);

        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            $this->wargaService->importFromExcel($request->file('file'));

            return redirect()->route('warga.index')->with('success', 'Data warga berhasil diimport.');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $errorMessages = [];
            foreach ($failures as $failure) {
                $errorMessages[] = 'Baris ' . $failure->row() . ': ' . implode(', ', $failure->errors());
            }
            return back()->with('error', 'Gagal import: ' . implode('; ', array_slice($errorMessages, 0, 3)));
        } catch (\Exception $e) {
            Log::error('Error importing warga: ' . $e->getMessage());
            return back()->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\WargaTemplateExport(),
            'template-import-warga.xlsx'
        );
    }

    public function exportPdf()
    {
        $this->authorize('export', Warga::class);

        try {
            $warga = Warga::with('kartuKeluarga')
                ->orderBy('nama_depan')
                ->orderBy('nama_belakang')
                ->get();

            $settings = \App\Models\Setting::getGroup('surat');

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('exports.warga-pdf', compact('warga', 'settings'));
            $pdf->setPaper('a4', 'landscape');

            return $pdf->download('data-warga-' . date('Y-m-d') . '.pdf');
        } catch (\Exception $e) {
            Log::error('Error exporting warga to PDF: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat mengekspor data ke PDF.');
        }
    }

    /**
     * Check if NIK already exists (for real-time validation)
     */
    public function checkNik(Request $request)
    {
        $nik = $request->get('nik');
        $excludeId = $request->get('exclude_id'); // For edit form, exclude current warga

        if (!$nik || strlen($nik) !== 16) {
            return response()->json(['exists' => false, 'valid' => false]);
        }

        $query = Warga::where('nik', $nik);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        $exists = $query->exists();

        return response()->json([
            'exists' => $exists,
            'valid' => true,
            'message' => $exists ? 'NIK sudah terdaftar di sistem.' : null
        ]);
    }
}
