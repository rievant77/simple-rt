<?php

namespace App\Http\Controllers;

use App\Services\LaporanService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanKeuanganController extends Controller
{
    protected LaporanService $laporanService;

    public function __construct(LaporanService $laporanService)
    {
        $this->laporanService = $laporanService;
    }

    /**
     * Show financial dashboard with charts.
     */
    public function index(Request $request)
    {
        $tahun = (int) $request->get('tahun', Carbon::now()->year);
        $bulan = (int) $request->get('bulan', Carbon::now()->month);

        $summary = $this->laporanService->getFinancialSummary($bulan, $tahun);
        $yearlyTrend = $this->laporanService->getYearlyTrend($tahun);
        $incomeByType = $this->laporanService->getIncomeByType($tahun);
        $expenseByCategory = $this->laporanService->getExpenseByCategory($tahun);

        return view('admin.laporan.keuangan.index', compact(
            'summary',
            'yearlyTrend',
            'incomeByType',
            'expenseByCategory',
            'tahun',
            'bulan'
        ));
    }

    /**
     * Show tunggakan (unpaid dues) report.
     */
    public function tunggakan(Request $request)
    {
        $tahun = (int) $request->get('tahun', Carbon::now()->year);
        $bulan = (int) $request->get('bulan', Carbon::now()->month);

        $report = $this->laporanService->getTunggakanReport($bulan, $tahun);

        return view('admin.laporan.keuangan.tunggakan', compact('report', 'bulan', 'tahun'));
    }

    /**
     * Export monthly report to PDF.
     */
    public function exportPdf(Request $request)
    {
        $tahun = (int) $request->get('tahun', Carbon::now()->year);
        $bulan = (int) $request->get('bulan', Carbon::now()->month);

        $data = $this->laporanService->generateMonthlyReportData($bulan, $tahun);
        $data['settings'] = \App\Models\Setting::getGroup('general');

        // Using basic HTML export since DomPDF might not be installed
        $html = view('admin.laporan.keuangan.pdf', $data)->render();

        $filename = sprintf('laporan-keuangan-%02d-%d.html', $bulan, $tahun);

        return response($html)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * API endpoint for chart data.
     */
    public function chartData(Request $request)
    {
        $tahun = (int) $request->get('tahun', Carbon::now()->year);

        return response()->json([
            'yearly_trend' => $this->laporanService->getYearlyTrend($tahun),
            'income_by_type' => $this->laporanService->getIncomeByType($tahun),
            'expense_by_category' => $this->laporanService->getExpenseByCategory($tahun),
        ]);
    }
}
