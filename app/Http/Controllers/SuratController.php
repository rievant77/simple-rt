<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use App\Models\Warga;
use App\Models\ActivityLog;
use App\Http\Requests\SuratStoreRequest;
use App\Http\Requests\SuratUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SuratController extends Controller
{
    public function index(Request $request)
    {
        $query = Surat::with(['warga', 'user']);

        if ($request->has('tipe') && in_array($request->tipe, ['personal', 'publik'])) {
            $query->where('tipe', $request->tipe);
        }

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_surat', 'like', "%{$search}%")
                    ->orWhere('jenis', 'like', "%{$search}%")
                    ->orWhere('keperluan', 'like', "%{$search}%")
                    ->orWhereHas('warga', function ($w) use ($search) {
                        $w->where('nama', 'like', "%{$search}%");
                    });
            });
        }

        $sort = $request->get('sort', 'created_at');
        $order = $request->get('order', 'desc');
        $allowedSorts = ['nomor_surat', 'jenis', 'status', 'tanggal_surat', 'created_at'];

        if (in_array($sort, $allowedSorts)) {
            $query->orderBy($sort, $order);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $perPage = $request->get('per_page', 15);
        $surat = $query->paginate($perPage)->withQueryString();

        return view('admin.surat.index', compact('surat'));
    }

    public function create()
    {
        $warga = Warga::orderBy('nama')->get();
        return view('admin.surat.create', compact('warga'));
    }

    public function store(SuratStoreRequest $request)
    {
        try {
            $validated = $request->validated();

            $settings = \App\Models\Setting::getSuratSettings();
            $rt = $settings['nama_rt'] ?? 'RT 05';
            $rw = $settings['nama_rw'] ?? 'RW 02';

            if ($validated['tipe'] === 'publik') {
                $format = $settings['format_nomor_surat_publik'] ?? '{no}/UND/{rt}/{bulan}/{tahun}';
            } else {
                $format = $settings['format_nomor_surat'] ?? '{no}/{rt}/{rw}/{bulan}/{tahun}';
            }

            $monthRomawi = $this->numberToRoman(date('n'));
            $year = date('Y');
            $count = Surat::where('tipe', $validated['tipe'])->whereYear('created_at', $year)->count();

            do {
                $count++;
                $noUrut = sprintf("%03d", $count);
                $rtClean = str_replace(' ', '', $rt);
                $rwClean = str_replace(' ', '', $rw);
                $noSurat = str_replace(
                    ['{no}', '{rt}', '{rw}', '{bulan}', '{tahun}'],
                    [$noUrut, $rtClean, $rwClean, $monthRomawi, $year],
                    $format
                );
            } while (Surat::where('nomor_surat', $noSurat)->exists());

            $surat = Surat::create([
                'nomor_surat' => $noSurat,
                'tipe' => $validated['tipe'],
                'warga_id' => $validated['warga_id'] ?? null,
                'jenis' => $validated['jenis'],
                'subjek' => $validated['subjek'] ?? null,
                'tempat_acara' => $validated['tempat_acara'] ?? null,
                'waktu_acara' => $validated['waktu_acara'] ?? null,
                'keperluan' => $validated['keperluan'],
                'isi_surat' => $validated['keterangan'] ?? null,
                'penandatangan' => $validated['penandatangan'] ?? 'ketua',
                'status' => 'menunggu_approval',
                'tanggal_surat' => $validated['tanggal_surat'] ?? now(),
            ]);

            ActivityLog::logCreate($surat, "Membuat surat: {$surat->nomor_surat}");

            return redirect()->route('surat.show', $surat)->with('success', 'Surat berhasil dibuat.');
        } catch (\Exception $e) {
            Log::error('Error storing surat: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat membuat surat.');
        }
    }

    public function show(Surat $surat)
    {
        $settings = \App\Models\Setting::getSuratSettings();
        $generalSettings = \App\Models\Setting::getGroup('general');
        $settings = array_merge($generalSettings, $settings);
        return view('admin.surat.show', compact('surat', 'settings'));
    }

    public function edit(Surat $surat)
    {
        $warga = Warga::orderBy('nama')->get();
        return view('admin.surat.edit', compact('surat', 'warga'));
    }

    public function update(SuratUpdateRequest $request, Surat $surat)
    {
        try {
            $oldValues = $surat->toArray();
            $validated = $request->validated();

            if (empty($validated['tanggal_surat'])) {
                unset($validated['tanggal_surat']);
            }

            $surat->update($validated);

            ActivityLog::logUpdate($surat, $oldValues, "Memperbarui surat: {$surat->nomor_surat}");

            return redirect()->route('surat.show', $surat)->with('success', 'Data surat diperbarui.');
        } catch (\Exception $e) {
            Log::error('Error updating surat: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat memperbarui surat.');
        }
    }

    public function destroy(Surat $surat)
    {
        try {
            ActivityLog::logDelete($surat, "Menghapus surat: {$surat->nomor_surat}");
            $surat->delete();

            return redirect()->route('surat.index')->with('success', 'Surat dihapus.');
        } catch (\Exception $e) {
            Log::error('Error deleting surat: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menghapus surat.');
        }
    }

    public function bulkDestroy(Request $request)
    {
        try {
            $validated = $request->validate([
                'ids' => 'required|array',
                'ids.*' => 'exists:surat,id',
            ]);

            $surats = Surat::whereIn('id', $validated['ids'])->get();
            foreach ($surats as $s) {
                ActivityLog::logDelete($s, "Menghapus surat (bulk): {$s->nomor_surat}");
            }
            Surat::whereIn('id', $validated['ids'])->delete();

            return response()->json(['success' => true, 'message' => count($validated['ids']) . ' surat berhasil dihapus.']);
        } catch (\Exception $e) {
            Log::error('Error bulk deleting surat: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan saat menghapus data.'], 500);
        }
    }

    public function approve(Surat $surat)
    {
        try {
            $oldValues = $surat->toArray();
            $surat->update(['status' => 'approved']);

            ActivityLog::log('approve', "Menyetujui surat: {$surat->nomor_surat}", $surat, $oldValues, $surat->toArray());

            return back()->with('success', 'Surat telah disetujui.');
        } catch (\Exception $e) {
            Log::error('Error approving surat: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menyetujui surat.');
        }
    }

    public function print(Surat $surat)
    {
        $settings = \App\Models\Setting::getSuratSettings();
        $generalSettings = \App\Models\Setting::getGroup('general');
        $settings = array_merge($generalSettings, $settings);

        return view('admin.surat.print_view', compact('surat', 'settings'));
    }

    private function numberToRoman($number)
    {
        $map = array('M' => 1000, 'CM' => 900, 'D' => 500, 'CD' => 400, 'C' => 100, 'XC' => 90, 'L' => 50, 'XL' => 40, 'X' => 10, 'IX' => 9, 'V' => 5, 'IV' => 4, 'I' => 1);
        $returnValue = '';
        while ($number > 0) {
            foreach ($map as $roman => $int) {
                if ($number >= $int) {
                    $number -= $int;
                    $returnValue .= $roman;
                    break;
                }
            }
        }
        return $returnValue;
    }
}
