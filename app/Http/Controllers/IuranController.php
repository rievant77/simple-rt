<?php

namespace App\Http\Controllers;

use App\Models\Iuran;
use App\Models\KartuKeluarga;
use App\Models\JenisIuran;
use App\Models\ActivityLog;
use App\Http\Requests\IuranStoreRequest;
use App\Http\Requests\IuranUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class IuranController extends Controller
{
    public function index(Request $request)
    {
        $bulan = (int) $request->get('bulan', Carbon::now()->month);
        $tahun = (int) $request->get('tahun', Carbon::now()->year);
        $jenisIuranId = $request->get('jenis_iuran');

        $query = Iuran::with(['kartuKeluarga.kepalaKeluarga', 'jenisIuran'])
            ->where('bulan', $bulan)
            ->where('tahun', $tahun);

        // Filter by jenis iuran
        if ($request->filled('jenis_iuran')) {
            $query->where('jenis_iuran_id', $jenisIuranId);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('kk')) {
            $query->where('kartu_keluarga_id', $request->kk);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('kartuKeluarga.kepalaKeluarga', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%");
            });
        }

        $sort = $request->get('sort', 'status');
        $order = $request->get('order', 'asc');
        $allowedSorts = ['nominal', 'status', 'tanggal_bayar', 'created_at'];

        if (in_array($sort, $allowedSorts)) {
            $query->orderBy($sort, $order);
        } else {
            $query->orderBy('status', 'asc');
        }

        $perPage = $request->get('per_page', 20);
        $iuran = $query->paginate($perPage)->withQueryString();
        $jenisIuran = JenisIuran::where('is_active', true)->get();

        // Build base query for summary stats
        $summaryQuery = Iuran::where('bulan', $bulan)->where('tahun', $tahun);
        if ($request->filled('jenis_iuran')) {
            $summaryQuery->where('jenis_iuran_id', $jenisIuranId);
        }

        $totalKK = KartuKeluarga::count();
        $lunas = (clone $summaryQuery)->where('status', 'lunas')->count();
        $belumBayar = (clone $summaryQuery)->where('status', 'belum_bayar')->count();
        $totalPemasukan = (clone $summaryQuery)->where('status', 'lunas')->sum('nominal');

        // Get summary per jenis iuran for breakdown cards
        $summaryPerJenis = JenisIuran::where('is_active', true)
            ->withCount([
                'iuran as lunas_count' => function ($q) use ($bulan, $tahun) {
                    $q->where('bulan', $bulan)->where('tahun', $tahun)->where('status', 'lunas');
                },
                'iuran as belum_bayar_count' => function ($q) use ($bulan, $tahun) {
                    $q->where('bulan', $bulan)->where('tahun', $tahun)->where('status', 'belum_bayar');
                }
            ])
            ->withSum(['iuran as total_lunas' => function ($q) use ($bulan, $tahun) {
                $q->where('bulan', $bulan)->where('tahun', $tahun)->where('status', 'lunas');
            }], 'nominal')
            ->get();

        return view('admin.iuran.index', compact(
            'iuran',
            'jenisIuran',
            'bulan',
            'tahun',
            'totalKK',
            'lunas',
            'belumBayar',
            'totalPemasukan',
            'summaryPerJenis',
            'jenisIuranId'
        ));
    }

    public function create(Request $request)
    {
        $kartuKeluarga = KartuKeluarga::with('kepalaKeluarga')->orderBy('no_kk')->get();
        $jenisIuran = JenisIuran::where('is_active', true)->get();
        $selectedKK = $request->get('kk');

        return view('admin.iuran.create', compact('kartuKeluarga', 'jenisIuran', 'selectedKK'));
    }

    public function store(IuranStoreRequest $request)
    {
        try {
            $validated = $request->validated();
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
                return back()->withInput()->with('error', $msg);
            }

            if ($validated['status'] === 'lunas' && empty($validated['tanggal_bayar'])) {
                $validated['tanggal_bayar'] = Carbon::now();
            }

            $iuran = Iuran::create($validated);

            ActivityLog::logCreate($iuran, "Menambahkan iuran untuk KK ID: {$iuran->kartu_keluarga_id}");

            return redirect()->route('iuran.index', ['bulan' => $validated['bulan'], 'tahun' => $validated['tahun']])
                ->with('success', 'Data iuran berhasil ditambahkan.');
        } catch (\Exception $e) {
            Log::error('Error storing iuran: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan data iuran.');
        }
    }

    public function edit(Iuran $iuran)
    {
        $kartuKeluarga = KartuKeluarga::with('kepalaKeluarga')->orderBy('no_kk')->get();
        $jenisIuran = JenisIuran::where('is_active', true)->get();

        return view('admin.iuran.edit', compact('iuran', 'kartuKeluarga', 'jenisIuran'));
    }

    public function update(IuranUpdateRequest $request, Iuran $iuran)
    {
        try {
            $oldValues = $iuran->toArray();
            $validated = $request->validated();

            if ($validated['status'] === 'lunas' && empty($validated['tanggal_bayar'])) {
                $validated['tanggal_bayar'] = Carbon::now();
            }

            $iuran->update($validated);

            ActivityLog::logUpdate($iuran, $oldValues, "Memperbarui iuran ID: {$iuran->id}");

            return redirect()->route('iuran.index', ['bulan' => $iuran->bulan, 'tahun' => $iuran->tahun])
                ->with('success', 'Data iuran berhasil diperbarui.');
        } catch (\Exception $e) {
            Log::error('Error updating iuran: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat memperbarui data iuran.');
        }
    }

    public function destroy(Iuran $iuran)
    {
        try {
            $bulan = $iuran->bulan;
            $tahun = $iuran->tahun;

            ActivityLog::logDelete($iuran, "Menghapus iuran ID: {$iuran->id}");
            $iuran->delete();

            return redirect()->route('iuran.index', ['bulan' => $bulan, 'tahun' => $tahun])
                ->with('success', 'Data iuran berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('Error deleting iuran: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menghapus data iuran.');
        }
    }

    public function bulkDestroy(Request $request)
    {
        try {
            $validated = $request->validate([
                'ids' => 'required|array',
                'ids.*' => 'exists:iuran,id',
            ]);

            $iurans = Iuran::whereIn('id', $validated['ids'])->get();
            foreach ($iurans as $iuran) {
                ActivityLog::logDelete($iuran, "Menghapus iuran (bulk) ID: {$iuran->id}");
            }
            Iuran::whereIn('id', $validated['ids'])->delete();

            return response()->json(['success' => true, 'message' => count($validated['ids']) . ' data iuran berhasil dihapus.']);
        } catch (\Exception $e) {
            Log::error('Error bulk deleting iuran: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan saat menghapus data.'], 500);
        }
    }

    public function export(Request $request)
    {
        try {
            $bulan = $request->get('bulan');
            $tahun = $request->get('tahun', date('Y'));
            $jenisIuranId = $request->get('jenis_iuran');

            $jenisNama = '';
            if ($jenisIuranId) {
                $jenis = JenisIuran::find($jenisIuranId);
                $jenisNama = $jenis ? '-' . str_replace(' ', '-', strtolower($jenis->nama)) : '';
            }

            $filename = 'iuran' . $jenisNama . '-' . ($bulan ? sprintf('%02d-', $bulan) : '') . $tahun . '.xlsx';

            ActivityLog::log('export', 'Mengekspor data iuran ke Excel');

            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\IuranExport($bulan, $tahun, $jenisIuranId),
                $filename
            );
        } catch (\Exception $e) {
            Log::error('Error exporting iuran: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat mengekspor data.');
        }
    }

    public function exportPdf(Request $request)
    {
        try {
            $bulan = $request->get('bulan');
            $tahun = $request->get('tahun', date('Y'));
            $jenisIuranId = $request->get('jenis_iuran');

            $namaBulan = [
                1 => 'Januari',
                2 => 'Februari',
                3 => 'Maret',
                4 => 'April',
                5 => 'Mei',
                6 => 'Juni',
                7 => 'Juli',
                8 => 'Agustus',
                9 => 'September',
                10 => 'Oktober',
                11 => 'November',
                12 => 'Desember'
            ];

            // Build query
            $query = Iuran::with(['kartuKeluarga.kepalaKeluarga', 'jenisIuran']);

            if ($bulan) {
                $query->where('bulan', $bulan);
            }
            $query->where('tahun', $tahun);

            if ($jenisIuranId) {
                $query->where('jenis_iuran_id', $jenisIuranId);
            }

            $data = $query->orderBy('kartu_keluarga_id')->get();

            // Get jenis nama for title
            $jenisNama = '';
            if ($jenisIuranId) {
                $jenis = JenisIuran::find($jenisIuranId);
                $jenisNama = $jenis ? $jenis->nama : '';
            }

            // Build periode string
            $periode = $bulan
                ? $namaBulan[$bulan] . ' ' . $tahun
                : 'Tahun ' . $tahun;

            // Summary stats
            $totalData = $data->count();
            $totalLunas = $data->where('status', 'lunas')->count();
            $totalBelum = $data->where('status', 'belum_bayar')->count();
            $totalPemasukan = $data->where('status', 'lunas')->sum('nominal');

            // Get settings
            $settings = \App\Models\Setting::getGroup('general');

            $pdfData = [
                'data' => $data,
                'periode' => $periode,
                'jenisNama' => $jenisNama,
                'totalData' => $totalData,
                'totalLunas' => $totalLunas,
                'totalBelum' => $totalBelum,
                'totalPemasukan' => $totalPemasukan,
                'settings' => $settings,
                'generatedAt' => Carbon::now()->format('d/m/Y H:i'),
            ];

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.iuran.pdf', $pdfData);
            $pdf->setPaper('a4', 'landscape');

            // Build filename
            $jenisSlug = $jenisNama ? '-' . str_replace(' ', '-', strtolower($jenisNama)) : '';
            $filename = 'iuran' . $jenisSlug . '-' . ($bulan ? sprintf('%02d-', $bulan) : '') . $tahun . '.pdf';

            return $pdf->download($filename);
        } catch (\Exception $e) {
            Log::error('Error exporting PDF iuran: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat mengekspor PDF.');
        }
    }

    public function exportRekapMingguan(Request $request)
    {
        try {
            $bulan = (int) $request->get('bulan', Carbon::now()->month);
            $tahun = (int) $request->get('tahun', Carbon::now()->year);
            $jenisIuranId = $request->get('jenis_iuran');

            // Validate jenis iuran
            if (!$jenisIuranId) {
                return back()->with('error', 'Pilih jenis iuran terlebih dahulu.');
            }

            $jenisIuran = JenisIuran::find($jenisIuranId);
            if (!$jenisIuran) {
                return back()->with('error', 'Jenis iuran tidak ditemukan.');
            }

            $namaBulan = [
                1 => 'Januari',
                2 => 'Februari',
                3 => 'Maret',
                4 => 'April',
                5 => 'Mei',
                6 => 'Juni',
                7 => 'Juli',
                8 => 'Agustus',
                9 => 'September',
                10 => 'Oktober',
                11 => 'November',
                12 => 'Desember'
            ];

            // Determine number of weeks in the month (default 5)
            $jumlahMinggu = $request->get('minggu', 5);

            // Get all KK
            $allKK = KartuKeluarga::with('kepalaKeluarga')->orderBy('no_kk')->get();

            // Get iuran data for this jenis, bulan, tahun grouped by KK and minggu
            $iuranData = Iuran::where('jenis_iuran_id', $jenisIuranId)
                ->where('bulan', $bulan)
                ->where('tahun', $tahun)
                ->get()
                ->groupBy('kartu_keluarga_id');

            // Build matrix data
            $data = [];
            $totalTerbayar = 0;
            $totalPerMinggu = [];

            foreach ($allKK as $kk) {
                $row = [
                    'no_kk' => $kk->no_kk,
                    'nama' => $kk->kepalaKeluarga?->nama ?? 'N/A',
                    'minggu' => [],
                    'total' => 0,
                ];

                $kkIuran = $iuranData->get($kk->id, collect());

                for ($m = 1; $m <= $jumlahMinggu; $m++) {
                    $payment = $kkIuran->firstWhere('minggu', $m);
                    $nominal = $payment && $payment->status === 'lunas' ? (float) $payment->nominal : 0;
                    $row['minggu'][$m] = $nominal;
                    $row['total'] += $nominal;

                    if (!isset($totalPerMinggu[$m])) {
                        $totalPerMinggu[$m] = 0;
                    }
                    $totalPerMinggu[$m] += $nominal;
                }

                $totalTerbayar += $row['total'];
                $data[] = $row;
            }

            // Calculate target
            $targetPemasukan = $allKK->count() * $jenisIuran->nominal * $jumlahMinggu;

            $pdfData = [
                'data' => $data,
                'periode' => $namaBulan[$bulan] . ' ' . $tahun,
                'jenisNama' => $jenisIuran->nama,
                'tarifNormal' => $jenisIuran->nominal,
                'jumlahMinggu' => $jumlahMinggu,
                'totalKK' => $allKK->count(),
                'targetPemasukan' => $targetPemasukan,
                'totalTerbayar' => $totalTerbayar,
                'totalPerMinggu' => $totalPerMinggu,
                'settings' => \App\Models\Setting::getGroup('general'),
                'generatedAt' => Carbon::now()->format('d/m/Y H:i'),
            ];

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.iuran.pdf-mingguan', $pdfData);
            $pdf->setPaper('a4', 'landscape');

            $jenisSlug = str_replace(' ', '-', strtolower($jenisIuran->nama));
            $filename = 'rekap-mingguan-' . $jenisSlug . '-' . sprintf('%02d', $bulan) . '-' . $tahun . '.pdf';

            return $pdf->download($filename);
        } catch (\Exception $e) {
            Log::error('Error exporting rekap mingguan: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat mengekspor rekap mingguan.');
        }
    }
}
