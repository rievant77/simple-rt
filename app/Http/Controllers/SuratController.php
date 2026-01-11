<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use App\Models\Warga;
use App\Models\KartuKeluarga;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class SuratController extends Controller
{
    public function index(Request $request)
    {
        $query = Surat::with(['warga', 'user']);

        // Filter by Type
        if ($request->has('tipe') && in_array($request->tipe, ['personal', 'publik'])) {
            $query->where('tipe', $request->tipe);
        }

        // Search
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

        // Sorting
        $sort = $request->get('sort', 'created_at');
        $order = $request->get('order', 'desc');
        $allowedSorts = ['nomor_surat', 'jenis', 'status', 'tanggal_surat', 'created_at'];

        if (in_array($sort, $allowedSorts)) {
            $query->orderBy($sort, $order);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $surat = $query->paginate(15)->withQueryString();

        return view('admin.surat.index', compact('surat'));
    }

    public function create()
    {
        $warga = Warga::orderBy('nama')->get();
        return view('admin.surat.create', compact('warga'));
    }

    public function store(Request $request)
    {

        $validated = $request->validate([
            'tipe' => 'required|in:personal,publik',
            'warga_id' => 'required_if:tipe,personal|nullable|exists:warga,id',
            'jenis' => 'required|string',
            'keperluan' => 'required|string',
            'subjek' => 'required_if:tipe,publik|nullable|string|max:255',
            'tempat_acara' => 'nullable|string|max:255',
            'waktu_acara' => 'nullable|date',
            'keperluan' => 'required|string',
            'keterangan' => 'nullable|string',
            'tanggal_surat' => 'nullable|date',
        ]);

        // Get global settings
        $settings = \App\Models\Setting::getSuratSettings();
        $rt = $settings['nama_rt'] ?? 'RT 05';
        $rw = $settings['nama_rw'] ?? 'RW 02';

        // Generate No Surat
        if ($validated['tipe'] === 'publik') {
            $format = $settings['format_nomor_surat_publik'] ?? '{no}/UND/{rt}/{bulan}/{tahun}';
        } else {
            $format = $settings['format_nomor_surat'] ?? '{no}/{rt}/{rw}/{bulan}/{tahun}';
        }

        $monthRomawi = $this->numberToRoman(date('n'));
        $year = date('Y');
        // Generate No Surat with Uniqueness Check
        $count = Surat::where('tipe', $validated['tipe'])
            ->whereYear('created_at', $year)
            ->count();

        do {
            $count++;
            $noUrut = sprintf("%03d", $count);

            // Clean RT/RW names (remove spaces)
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
            'isi_surat' => $validated['keterangan'] ?? null, // Additional notes
            'status' => 'menunggu_approval',
            'tanggal_surat' => $validated['tanggal_surat'] ?? now(),
        ]);

        return redirect()->route('surat.show', $surat)->with('success', 'Surat berhasil dibuat.');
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

    public function update(Request $request, Surat $surat)
    {
        $validated = $request->validate([
            'keperluan' => 'required|string',
            'tanggal_surat' => 'nullable|date',
            'keterangan' => 'nullable|string',
        ]);

        if (empty($validated['tanggal_surat'])) {
            unset($validated['tanggal_surat']);
        }

        $surat->update($validated);

        return redirect()->route('surat.show', $surat)->with('success', 'Data surat diperbarui.');
    }

    public function destroy(Surat $surat)
    {
        $surat->delete();
        return redirect()->route('surat.index')->with('success', 'Surat dihapus.');
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:surat,id',
        ]);

        Surat::whereIn('id', $validated['ids'])->delete();

        return response()->json(['success' => true, 'message' => count($validated['ids']) . ' surat berhasil dihapus.']);
    }

    public function approve(Surat $surat)
    {
        $surat->update(['status' => 'approved']);
        return back()->with('success', 'Surat telah disetujui.');
    }

    public function print(Surat $surat)
    {
        $settings = \App\Models\Setting::getSuratSettings();
        $generalSettings = \App\Models\Setting::getGroup('general');
        $settings = array_merge($generalSettings, $settings);

        return view('admin.surat.print_view', compact('surat', 'settings'));
    }

    // Helper function for Roman Numerals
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
