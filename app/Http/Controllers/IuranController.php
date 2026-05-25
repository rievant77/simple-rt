<?php

namespace App\Http\Controllers;

use App\Models\Iuran;
use App\Models\KartuKeluarga;
use App\Models\JenisIuran;
use App\Models\ActivityLog;
use App\Http\Requests\IuranStoreRequest;
use App\Http\Requests\IuranUpdateRequest;
use App\Services\IuranPaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class IuranController extends Controller
{
    public function index(Request $request)
    {
        $bulan = (int) $request->get('bulan', Carbon::now()->month);
        $tahun = (int) $request->get('tahun', Carbon::now()->year);
        $minggu = (int) $request->get('minggu', 0);
        $tanggal = $request->get('tanggal', Carbon::now()->format('Y-m-d'));
        $jenisIuranId = $request->get('jenis_iuran');

        $selectedJenis = null;
        if ($jenisIuranId) {
            $selectedJenis = JenisIuran::find($jenisIuranId);
        }

        $query = Iuran::with(['kartuKeluarga.kepalaKeluarga', 'jenisIuran']);

        // Filter based on period
        if ($selectedJenis && $selectedJenis->periode === 'hari') {
            $query->whereDate('tanggal', $tanggal);
        } elseif ($selectedJenis && $selectedJenis->periode === 'minggu') {
            $query->where('bulan', $bulan)->where('tahun', $tahun);
            if ($minggu > 0) {
                $query->where('minggu', $minggu);
            }
        } else {
            $query->where('bulan', $bulan)->where('tahun', $tahun);
        }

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

        $allowedPerPage = [15, 25, 50, 100];
        $perPage = (int) $request->get('per_page', 15);
        if (!in_array($perPage, $allowedPerPage, true)) {
            $perPage = 15;
        }
        $iuran = $query->paginate($perPage)->withQueryString();
        $jenisIuran = JenisIuran::where('is_active', true)->get();
        $hasTerbayarColumn = Schema::hasColumn('iuran', 'terbayar');

        // Build base query for summary stats
        $summaryQuery = Iuran::query();
        if ($selectedJenis && $selectedJenis->periode === 'hari') {
            $summaryQuery->whereDate('tanggal', $tanggal);
        } else {
            $summaryQuery->where('bulan', $bulan)->where('tahun', $tahun);
            if ($selectedJenis && $selectedJenis->periode === 'minggu' && $minggu > 0) {
                $summaryQuery->where('minggu', $minggu);
            }
        }

        if ($request->filled('jenis_iuran')) {
            $summaryQuery->where('jenis_iuran_id', $jenisIuranId);
        }

        $totalKK = KartuKeluarga::count();
        $lunas = (clone $summaryQuery)->where('status', 'lunas')->count();
        $belumBayar = (clone $summaryQuery)->where('status', 'belum_bayar')->count();
        $totalPemasukan = $hasTerbayarColumn
            ? (clone $summaryQuery)->sum('terbayar')
            : (clone $summaryQuery)->where('status', 'lunas')->sum('nominal');

        // Get summary per jenis iuran for breakdown cards
        $summaryPerJenisQuery = JenisIuran::where('is_active', true)
            ->withCount([
                'iuran as lunas_count' => function ($q) use ($bulan, $tahun, $minggu, $tanggal) {
                    $q->where('status', 'lunas');
                    $q->where('bulan', $bulan)->where('tahun', $tahun);
                },
                'iuran as belum_bayar_count' => function ($q) use ($bulan, $tahun) {
                    $q->where('status', 'belum_bayar')
                      ->where('bulan', $bulan)->where('tahun', $tahun);
                }
            ]);

        if ($hasTerbayarColumn) {
            $summaryPerJenisQuery->withSum(['iuran as total_lunas' => function ($q) use ($bulan, $tahun) {
                $q->where('bulan', $bulan)->where('tahun', $tahun);
            }], 'terbayar');
        } else {
            $summaryPerJenisQuery->withSum(['iuran as total_lunas' => function ($q) use ($bulan, $tahun) {
                $q->where('status', 'lunas')
                    ->where('bulan', $bulan)->where('tahun', $tahun);
            }], 'nominal');
        }

        $summaryPerJenis = $summaryPerJenisQuery->get();

        return view('admin.iuran.index', compact(
            'iuran',
            'jenisIuran',
            'bulan',
            'tahun',
            'minggu',
            'tanggal',
            'totalKK',
            'lunas',
            'belumBayar',
            'totalPemasukan',
            'summaryPerJenis',
            'jenisIuranId',
            'selectedJenis',
            'hasTerbayarColumn'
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

            $jenisIuran = JenisIuran::find($validated['jenis_iuran_id']);
            if ($jenisIuran->periode === 'hari') {
                $date = Carbon::parse($validated['tanggal']);
                $validated['bulan'] = $date->month;
                $validated['tahun'] = $date->year;
                $validated['minggu'] = 0;
            }

            // Check if already exists
            $query = Iuran::where('kartu_keluarga_id', $validated['kartu_keluarga_id'])
                ->where('jenis_iuran_id', $validated['jenis_iuran_id']);

            if ($jenisIuran->periode === 'hari') {
                $query->whereDate('tanggal', $validated['tanggal']);
            } else {
                $query->where('bulan', $validated['bulan'])
                    ->where('tahun', $validated['tahun'])
                    ->where('minggu', $validated['minggu']);
            }

            if ($query->exists()) {
                return back()->withInput()->with('error', 'Data iuran untuk KK dan periode ini sudah ada.');
            }

            if ($validated['status'] === 'lunas' && empty($validated['tanggal_bayar'])) {
                $validated['tanggal_bayar'] = Carbon::now();
            }
            $validated['terbayar'] = $validated['status'] === 'lunas'
                ? (float) $validated['nominal']
                : 0;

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
            if ($validated['status'] === 'lunas') {
                $validated['terbayar'] = (float) $validated['nominal'];
            } else {
                $validated['terbayar'] = min((float) $iuran->terbayar, (float) $validated['nominal']);
                if ((float) $validated['terbayar'] >= (float) $validated['nominal']) {
                    $validated['status'] = 'lunas';
                    $validated['tanggal_bayar'] = $validated['tanggal_bayar'] ?? Carbon::now();
                } elseif ((float) $validated['terbayar'] <= 0) {
                    $validated['tanggal_bayar'] = null;
                }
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
            $minggu = $request->get('minggu');
            $tanggal = $request->get('tanggal');
            $jenisIuranId = $request->get('jenis_iuran');

            $namaBulan = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
                7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
            ];

            // Build query
            $query = Iuran::with(['kartuKeluarga.kepalaKeluarga', 'jenisIuran']);

            if ($tanggal) {
                $query->whereDate('tanggal', $tanggal);
                $periode = Carbon::parse($tanggal)->format('d/m/Y');
            } else {
                if ($bulan) {
                    $query->where('bulan', $bulan);
                }
                $query->where('tahun', $tahun);
                
                if ($minggu) {
                    $query->where('minggu', $minggu);
                }

                $periode = $bulan
                    ? $namaBulan[$bulan] . ' ' . $tahun
                    : 'Tahun ' . $tahun;
                
                if ($minggu) {
                    $periode .= " (Minggu {$minggu})";
                }
            }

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

    public function massGenerate(Request $request)
    {
        try {
            $bulan = (int) $request->get('bulan', Carbon::now()->month);
            $tahun = (int) $request->get('tahun', Carbon::now()->year);
            $minggu = (int) $request->get('minggu', 0);
            $tanggal = $request->get('tanggal');
            $jenisIuranId = $request->get('jenis_iuran');

            if (!$jenisIuranId) {
                return back()->with('error', 'Pilih jenis iuran terlebih dahulu.');
            }

            $jenisIuran = JenisIuran::findOrFail($jenisIuranId);
            $allKK = KartuKeluarga::all();
            $count = 0;

            foreach ($allKK as $kk) {
                $query = Iuran::where('kartu_keluarga_id', $kk->id)
                    ->where('jenis_iuran_id', $jenisIuranId);

                if ($jenisIuran->periode === 'hari') {
                    if (!$tanggal) continue;
                    $query->whereDate('tanggal', $tanggal);
                } elseif ($jenisIuran->periode === 'minggu') {
                    $query->where('bulan', $bulan)->where('tahun', $tahun)->where('minggu', $minggu);
                } else {
                    $query->where('bulan', $bulan)->where('tahun', $tahun);
                }

                $exists = $query->exists();

                if (!$exists) {
                    Iuran::create([
                        'kartu_keluarga_id' => $kk->id,
                        'jenis_iuran_id' => $jenisIuranId,
                        'bulan' => $bulan,
                        'tahun' => $tahun,
                        'minggu' => $jenisIuran->periode === 'minggu' ? $minggu : 0,
                        'tanggal' => $jenisIuran->periode === 'hari' ? $tanggal : null,
                        'nominal' => $jenisIuran->nominal,
                        'terbayar' => 0,
                        'status' => 'belum_bayar',
                    ]);
                    $count++;
                }
            }

            $periodeStr = $jenisIuran->periode === 'hari' ? $tanggal : ($jenisIuran->periode === 'minggu' ? "Minggu {$minggu}, {$bulan}/{$tahun}" : "{$bulan}/{$tahun}");
            ActivityLog::log('generate', "Generate data iuran {$jenisIuran->nama} periode {$periodeStr} untuk {$count} KK");

            return back()->with('success', "Berhasil membuat {$count} data iuran baru.");
        } catch (\Exception $e) {
            Log::error('Error mass generating iuran: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat generate data.');
        }
    }

    public function quickToggle(Iuran $iuran)
    {
        try {
            $oldStatus = $iuran->status;
            $newStatus = $oldStatus === 'lunas' ? 'belum_bayar' : 'lunas';

            $iuran->update([
                'status' => $newStatus,
                'tanggal_bayar' => $newStatus === 'lunas' ? Carbon::now() : null,
                'terbayar' => $newStatus === 'lunas' ? (float) $iuran->nominal : 0,
            ]);

            ActivityLog::logUpdate($iuran, ['status' => $oldStatus], "Toggle status iuran ke {$newStatus}");

            return response()->json([
                'success' => true,
                'status' => $newStatus,
                'message' => 'Status iuran berhasil diperbarui.'
            ]);
        } catch (\Exception $e) {
            Log::error('Error quick toggling iuran: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan.'], 500);
        }
    }

    public function bulkPay(Request $request)
    {
        try {
            $validated = $request->validate([
                'ids' => 'required|array',
                'ids.*' => 'exists:iuran,id',
            ]);

            $paymentService = app(IuranPaymentService::class);
            $count = 0;
            $totalNominal = 0;
            $paidAt = Carbon::now();

            $iuranList = Iuran::with('jenisIuran')
                ->whereIn('id', $validated['ids'])
                ->get();

            foreach ($iuranList as $iuran) {
                $sisa = max(0, (float) $iuran->nominal - (float) $iuran->terbayar);
                if ($sisa <= 0) {
                    continue;
                }

                $paymentService->applyPayment(
                    $iuran,
                    $sisa,
                    $paidAt,
                    'Pembayaran massal',
                    auth()->id()
                );
                $count++;
                $totalNominal += $sisa;
            }

            ActivityLog::log('bulk_pay', "Pembayaran massal untuk " . count($validated['ids']) . " data iuran");

            return response()->json([
                'success' => true,
                'message' => $count . ' data iuran berhasil dibayar. Total: Rp ' . number_format($totalNominal, 0, ',', '.'),
            ]);
        } catch (\Exception $e) {
            Log::error('Error bulk paying iuran: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan.'], 500);
        }
    }

    public function pay(Request $request, Iuran $iuran)
    {
        try {
            $validated = $request->validate([
                'nominal' => 'required',
                'tanggal_bayar' => 'nullable|date',
                'catatan' => 'nullable|string|max:255',
            ]);

            $nominal = $this->normalizePaymentNominal($validated['nominal']);
            if ($nominal <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nominal pembayaran harus lebih besar dari 0.',
                ], 422);
            }

            $paidAt = !empty($validated['tanggal_bayar'])
                ? Carbon::parse($validated['tanggal_bayar'])
                : Carbon::now();

            $result = app(IuranPaymentService::class)->applyPayment(
                $iuran,
                $nominal,
                $paidAt,
                $validated['catatan'] ?? null,
                auth()->id()
            );

            ActivityLog::log(
                'pay',
                'Pembayaran iuran nominal Rp ' . number_format($nominal, 0, ',', '.') . " untuk iuran ID: {$iuran->id}"
            );

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran berhasil dialokasikan.',
                'result' => $result,
            ]);
        } catch (\Throwable $e) {
            Log::error('Error paying iuran: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memproses pembayaran.',
            ], 500);
        }
    }

    private function normalizePaymentNominal(mixed $value): float
    {
        if (is_numeric($value)) {
            return (float) $value;
        }

        $cleaned = preg_replace('/[^\d]/', '', (string) $value);
        return (float) $cleaned;
    }
}
