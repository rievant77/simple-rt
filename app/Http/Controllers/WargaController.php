<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use App\Models\KartuKeluarga;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

use Illuminate\Support\Facades\Storage;

class WargaController extends Controller
{
    public function index(Request $request)
    {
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
                // Usia muda (tanggal lahir besar) -> tua
                // Order ASC means Youngest first (DESC date) -> Oldest (ASC date)
                // Actually: Usia 1 (young) < Usia 99 (old).
                // Sort Usia ASC = 0, 1, 2... = Tanggal Lahir DESC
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
        $kartuKeluarga = KartuKeluarga::orderBy('no_kk')->get();
        return view('admin.warga.create', compact('kartuKeluarga'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kartu_keluarga_id' => 'required|exists:kartu_keluarga,id',
            'nik' => 'required|string|size:16|unique:warga,nik',
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'no_hp' => 'nullable|string|max:15',
            'alamat' => 'nullable|string',
            'status_tinggal' => 'required|in:tetap,kontrak',
            'status_kawin' => 'required|in:belum_kawin,kawin,cerai_hidup,cerai_mati',
            'is_kepala_keluarga' => 'boolean',
            'hubungan_keluarga' => 'required|in:kepala,istri,anak,menantu,cucu,orang_tua,lainnya',
            'pekerjaan' => 'nullable|string|max:255',
            'status_pekerjaan' => 'nullable|in:tetap,tidak_tetap,pengangguran',
            'penghasilan' => 'nullable|in:<500000,500000-1000000,1000000-2500000,>2500000',
            'status_rumah' => 'nullable|in:milik_sendiri,sewa,dinas,menumpang',
            'kendaraan' => 'nullable|in:tidak_ada,motor,mobil,motor_mobil',
            'jumlah_tanggungan' => 'nullable|integer|min:0',
            'is_disabilitas' => 'boolean',
            'is_janda_duda' => 'boolean',
            'kondisi_khusus' => 'nullable|in:sehat,hamil,menyusui,sakit_kronis',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/warga'), $filename);
            $validated['foto'] = 'uploads/warga/' . $filename;
        }

        $validated['is_kepala_keluarga'] = $request->boolean('is_kepala_keluarga');
        $validated['is_disabilitas'] = $request->boolean('is_disabilitas');
        $validated['is_janda_duda'] = $request->boolean('is_janda_duda');

        Warga::create($validated);

        return redirect()->route('warga.index')->with('success', 'Data warga berhasil ditambahkan.');
    }

    public function show(Warga $warga)
    {
        $warga->load(['kartuKeluarga', 'bantuan', 'surat']);
        return view('admin.warga.show', compact('warga'));
    }

    public function edit(Warga $warga)
    {
        $kartuKeluarga = KartuKeluarga::orderBy('no_kk')->get();
        return view('admin.warga.edit', compact('warga', 'kartuKeluarga'));
    }

    public function update(Request $request, Warga $warga)
    {
        $validated = $request->validate([
            'kartu_keluarga_id' => 'required|exists:kartu_keluarga,id',
            'nik' => ['required', 'string', 'size:16', Rule::unique('warga')->ignore($warga->id)],
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'no_hp' => 'nullable|string|max:15',
            'alamat' => 'nullable|string',
            'status_tinggal' => 'required|in:tetap,kontrak',
            'status_kawin' => 'required|in:belum_kawin,kawin,cerai_hidup,cerai_mati',
            'is_kepala_keluarga' => 'boolean',
            'hubungan_keluarga' => 'required|in:kepala,istri,anak,menantu,cucu,orang_tua,lainnya',
            'pekerjaan' => 'nullable|string|max:255',
            'status_pekerjaan' => 'nullable|in:tetap,tidak_tetap,pengangguran',
            'penghasilan' => 'nullable|in:<500000,500000-1000000,1000000-2500000,>2500000',
            'status_rumah' => 'nullable|in:milik_sendiri,sewa,dinas,menumpang',
            'kendaraan' => 'nullable|in:tidak_ada,motor,mobil,motor_mobil',
            'jumlah_tanggungan' => 'nullable|integer|min:0',
            'is_disabilitas' => 'boolean',
            'is_janda_duda' => 'boolean',
            'kondisi_khusus' => 'nullable|in:sehat,hamil,menyusui,sakit_kronis',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            // Delete old photo
            if ($warga->foto && file_exists(public_path($warga->foto))) {
                unlink(public_path($warga->foto));
            }
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/warga'), $filename);
            $validated['foto'] = 'uploads/warga/' . $filename;
        }

        $validated['is_kepala_keluarga'] = $request->boolean('is_kepala_keluarga');
        $validated['is_disabilitas'] = $request->boolean('is_disabilitas');
        $validated['is_janda_duda'] = $request->boolean('is_janda_duda');

        $warga->update($validated);

        return redirect()->route('warga.index')->with('success', 'Data warga berhasil diperbarui.');
    }

    public function destroy(Warga $warga)
    {
        if ($warga->foto && file_exists(public_path($warga->foto))) {
            unlink(public_path($warga->foto));
        }
        $warga->delete();
        return redirect()->route('warga.index')->with('success', 'Data warga berhasil dihapus.');
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:warga,id',
        ]);

        $wargas = Warga::whereIn('id', $validated['ids'])->get();
        foreach ($wargas as $warga) {
            if ($warga->foto && file_exists(public_path($warga->foto))) {
                unlink(public_path($warga->foto));
            }
            $warga->delete();
        }

        return response()->json(['success' => true, 'message' => count($validated['ids']) . ' data warga berhasil dihapus.']);
    }

    public function export()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\WargaExport, 'data-warga-' . date('Y-m-d') . '.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\WargaImport, $request->file('file'));
            return redirect()->route('warga.index')->with('success', 'Data warga berhasil diimport.');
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
            // Sample row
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
