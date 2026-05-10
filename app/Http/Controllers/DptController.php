<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DptController extends Controller
{
    public function index(Request $request)
    {
        // Syarat DPT: Usia >= 17 tahun ATAU sudah menikah
        $minDate = Carbon::now()->subYears(17)->format('Y-m-d');

        $query = Warga::where(function ($q) use ($minDate) {
            $q->whereDate('tanggal_lahir', '<=', $minDate)
                ->orWhereIn('status_kawin', ['menikah', 'janda', 'duda']);
        })->where('status_tinggal', 'tetap'); // Only permanent residents usually vote

        // Filters
        if ($request->filled('jk')) {
            $query->where('jenis_kelamin', $request->jk);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nik', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%");
            });
        }

        $dpt = $query->orderBy('nama')->paginate(50)->withQueryString();

        if ($request->ajax()) {
            return view('admin.dpt.partials.table', compact('dpt'));
        }

        // Summary Stats
        $totalDpt = Warga::where(function ($q) use ($minDate) {
            $q->whereDate('tanggal_lahir', '<=', $minDate)
                ->orWhereIn('status_kawin', ['menikah', 'janda', 'duda']);
        })->where('status_tinggal', 'tetap')->count();

        $totalL = Warga::where(function ($q) use ($minDate) {
            $q->whereDate('tanggal_lahir', '<=', $minDate)
                ->orWhereIn('status_kawin', ['menikah', 'janda', 'duda']);
        })->where('status_tinggal', 'tetap')->where('jenis_kelamin', 'L')->count();

        $totalP = $totalDpt - $totalL;

        return view('admin.dpt.index', compact('dpt', 'totalDpt', 'totalL', 'totalP'));
    }

    public function export(Request $request)
    {
        // HTML export for print
        $minDate = Carbon::now()->subYears(17)->format('Y-m-d');

        $dpt = Warga::where(function ($q) use ($minDate) {
            $q->whereDate('tanggal_lahir', '<=', $minDate)
                ->orWhereIn('status_kawin', ['menikah', 'janda', 'duda']);
        })->where('status_tinggal', 'tetap')
            ->orderBy('nama')
            ->get();

        return view('admin.dpt.export', compact('dpt'));
    }

    public function exportExcel()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\DptExport,
            'dpt-' . date('Y-m-d') . '.xlsx'
        );
    }
}
