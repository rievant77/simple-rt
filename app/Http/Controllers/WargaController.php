<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use App\Models\KartuKeluarga;
use App\Models\ActivityLog;
use App\Http\Requests\WargaStoreRequest;
use App\Http\Requests\WargaUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WargaController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Warga::class);

        $query = Warga::with('kartuKeluarga');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nik', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('no_hp', 'like', "%{$search}%");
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
        $allowedSorts = ['nik', 'nama', 'jenis_kelamin', 'usia', 'status_tinggal', 'created_at'];

        if (in_array($sort, $allowedSorts)) {
            if ($sort === 'usia') {
                $dateOrder = $order === 'asc' ? 'desc' : 'asc';
                $query->orderBy('tanggal_lahir', $dateOrder);
            } else {
                $query->orderBy($sort, $order);
            }
        } else {
            $query->orderBy('nama', 'asc');
        }

        $warga = $query->paginate(15)->withQueryString();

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

            // Handle cropped base64 image
            if ($request->filled('foto') && str_starts_with($request->foto, 'data:image')) {
                $base64Image = $request->foto;
                $imageData = explode(',', $base64Image)[1];
                $imageData = base64_decode($imageData);
                $filename = 'warga_' . time() . '_' . uniqid() . '.jpg';
                $path = public_path('uploads/warga/' . $filename);

                if (!file_exists(public_path('uploads/warga'))) {
                    mkdir(public_path('uploads/warga'), 0755, true);
                }

                file_put_contents($path, $imageData);
                $validated['foto'] = 'warga/' . $filename;
            } elseif ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/warga'), $filename);
                $validated['foto'] = 'warga/' . $filename;
            }

            $warga = Warga::create($validated);

            ActivityLog::logCreate($warga, "Menambahkan data warga: {$warga->nama}");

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
            $oldValues = $warga->toArray();
            $validated = $request->validated();

            // Handle cropped base64 image
            if ($request->filled('foto') && str_starts_with($request->foto, 'data:image')) {
                // Delete old photo
                if ($warga->foto && file_exists(public_path('uploads/' . $warga->foto))) {
                    unlink(public_path('uploads/' . $warga->foto));
                }

                $base64Image = $request->foto;
                $imageData = explode(',', $base64Image)[1];
                $imageData = base64_decode($imageData);
                $filename = 'warga_' . time() . '_' . uniqid() . '.jpg';
                $path = public_path('uploads/warga/' . $filename);

                if (!file_exists(public_path('uploads/warga'))) {
                    mkdir(public_path('uploads/warga'), 0755, true);
                }

                file_put_contents($path, $imageData);
                $validated['foto'] = 'warga/' . $filename;
            } elseif ($request->hasFile('foto')) {
                // Delete old photo
                if ($warga->foto && file_exists(public_path('uploads/' . $warga->foto))) {
                    unlink(public_path('uploads/' . $warga->foto));
                }
                $file = $request->file('foto');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/warga'), $filename);
                $validated['foto'] = 'warga/' . $filename;
            }

            $warga->update($validated);

            ActivityLog::logUpdate($warga, $oldValues, "Memperbarui data warga: {$warga->nama}");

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
            $wargaNama = $warga->nama;
            if ($warga->foto && file_exists(public_path($warga->foto))) {
                unlink(public_path($warga->foto));
            }
            ActivityLog::logDelete($warga, "Menghapus data warga: {$wargaNama}");
            $warga->delete();

            return redirect()->route('warga.index')->with('success', 'Data warga berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('Error deleting warga: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menghapus data warga.');
        }
    }

    public function bulkDestroy(Request $request)
    {
        $this->authorize('delete', Warga::class);

        try {
            $validated = $request->validate([
                'ids' => 'required|array',
                'ids.*' => 'exists:warga,id',
            ]);

            $wargas = Warga::whereIn('id', $validated['ids'])->get();
            foreach ($wargas as $warga) {
                if ($warga->foto && file_exists(public_path($warga->foto))) {
                    unlink(public_path($warga->foto));
                }
                ActivityLog::logDelete($warga, "Menghapus data warga (bulk): {$warga->nama}");
                $warga->delete();
            }

            return response()->json(['success' => true, 'message' => count($validated['ids']) . ' data warga berhasil dihapus.']);
        } catch (\Exception $e) {
            Log::error('Error bulk deleting warga: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan saat menghapus data.'], 500);
        }
    }

    public function export()
    {
        $this->authorize('export', Warga::class);

        try {
            ActivityLog::log('export', 'Mengekspor data warga ke Excel');

            return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\WargaExport, 'data-warga-' . date('Y-m-d') . '.xlsx');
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
            \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\WargaImport, $request->file('file'));

            ActivityLog::log('import', 'Mengimport data warga dari file Excel');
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
        $headers = [
            'nik',
            'nama',
            'jenis_kelamin',
            'tempat_lahir',
            'tanggal_lahir',
            'status_kawin',
            'alamat_ktp',
            'no_hp',
            'no_kk',
            'status_tinggal',
            'pekerjaan',
            'status_pekerjaan',
            'penghasilan',
            'tanggungan',
            'kepemilikan_rumah',
            'disabilitas',
            'janda_duda',
            'kondisi_khusus'
        ];

        $callback = function () use ($headers) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $headers);
            fputcsv($file, [
                '3201010101000001',
                'Contoh Nama',
                'Laki-laki',
                'Jakarta',
                '1990-01-01',
                'menikah',
                'Jl. Contoh No. 1',
                '08123456789',
                '3201010101000001',
                'tetap',
                'Wiraswasta',
                'tetap',
                '1000000-2500000',
                '2',
                'milik_sendiri',
                'Tidak',
                'Tidak',
                'sehat'
            ]);
            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template-import-warga.csv"',
        ]);
    }
}
