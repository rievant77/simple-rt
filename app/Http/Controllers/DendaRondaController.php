<?php

namespace App\Http\Controllers;

use App\Models\DendaRonda;
use App\Models\KasKegiatan;
use App\Models\TransaksiKegiatan;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DendaRondaController extends Controller
{
    public function index(Request $request)
    {
        $query = DendaRonda::with(['warga', 'kehadiranRonda.anggotaRonda.jadwalRonda']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('warga_id')) {
            $query->where('warga_id', $request->warga_id);
        }

        if ($request->filled('bulan') && $request->filled('tahun')) {
            $query->whereHas('kehadiranRonda', function($q) use ($request) {
                $q->whereMonth('tanggal', $request->bulan)
                  ->whereYear('tanggal', $request->tahun);
            });
        }

        $denda = $query->orderBy('created_at', 'desc')->paginate(20);

        // Summary
        $totalDenda = DendaRonda::where('status', 'belum_bayar')->sum('nominal');
        $totalLunas = DendaRonda::where('status', 'lunas')->sum('nominal');
        $countBelumBayar = DendaRonda::where('status', 'belum_bayar')->count();

        return view('admin.denda-ronda.index', compact('denda', 'totalDenda', 'totalLunas', 'countBelumBayar'));
    }

    public function update(Request $request, DendaRonda $denda)
    {
        $request->validate([
            'status' => 'required|in:belum_bayar,lunas',
            'metode_bayar' => 'nullable|in:uang,beras',
            'tanggal_bayar' => 'nullable|date|required_if:status,lunas',
            'keterangan' => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            $oldStatus = $denda->status;
            $isNewLunas = $oldStatus !== 'lunas' && $request->status === 'lunas';
            $metodeBayar = $request->metode_bayar ?? 'uang';

            $denda->update([
                'status' => $request->status,
                'metode_bayar' => $request->status === 'lunas' ? $metodeBayar : null,
                'tanggal_bayar' => $request->status === 'lunas' ? ($request->tanggal_bayar ?? now()) : null,
                'keterangan' => $request->keterangan,
            ]);

            // Add to kas ONLY if paid with money (uang)
            if ($isNewLunas && $metodeBayar === 'uang') {
                $this->addToKas($denda);
            }

            DB::commit();

            $metodeTeks = $metodeBayar === 'beras' ? ' (dengan beras)' : ' (dengan uang)';
            ActivityLog::logUpdate($denda, ['status' => $oldStatus], "Update status denda: {$oldStatus} → {$request->status}{$metodeTeks}");

            return back()->with('success', 'Status denda berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating denda: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memperbarui denda.');
        }
    }

    public function bayarMassal(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:denda_ronda,id',
            'metode_bayar' => 'required|in:uang,beras',
        ]);

        try {
            DB::beginTransaction();

            $metodeBayar = $request->metode_bayar;
            $dendaList = DendaRonda::whereIn('id', $request->ids)
                ->where('status', 'belum_bayar')
                ->get();

            $totalNominal = 0;
            foreach ($dendaList as $denda) {
                $denda->update([
                    'status' => 'lunas',
                    'metode_bayar' => $metodeBayar,
                    'tanggal_bayar' => now(),
                ]);
                $totalNominal += $denda->nominal;
            }

            // Add total to kas ONLY if paid with money
            if ($totalNominal > 0 && $metodeBayar === 'uang') {
                $this->addBulkToKas($totalNominal, count($dendaList));
            }

            DB::commit();

            $metodeTeks = $metodeBayar === 'beras' ? 'beras' : 'uang';
            ActivityLog::log('bayar_denda', "Bayar massal " . count($dendaList) . " denda ronda dengan {$metodeTeks}, total Rp " . number_format($totalNominal, 0, ',', '.'));

            return response()->json(['success' => true, 'message' => count($dendaList) . ' denda berhasil dilunasi.']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error bulk paying denda: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan.'], 500);
        }
    }

    /**
     * Add denda payment to active kas kegiatan
     */
    private function addToKas(DendaRonda $denda): void
    {
        $kasAktif = KasKegiatan::where('status', 'aktif')->first();

        if (!$kasAktif) {
            return;
        }

        $namaWarga = $denda->warga->nama_alias ?: $denda->warga->nama;
        $tanggal = $denda->kehadiranRonda->tanggal->format('d/m/Y');

        TransaksiKegiatan::create([
            'kas_kegiatan_id' => $kasAktif->id,
            'tanggal' => now(),
            'keterangan' => "Denda ronda: {$namaWarga} ({$tanggal})",
            'jenis' => 'masuk',
            'nominal' => $denda->nominal,
            'user_id' => auth()->id(),
        ]);
    }

    /**
     * Add bulk denda payment to active kas kegiatan
     */
    private function addBulkToKas(float $totalNominal, int $count): void
    {
        $kasAktif = KasKegiatan::where('status', 'aktif')->first();

        if (!$kasAktif) {
            return;
        }

        TransaksiKegiatan::create([
            'kas_kegiatan_id' => $kasAktif->id,
            'tanggal' => now(),
            'keterangan' => "Pembayaran denda ronda ({$count} orang)",
            'jenis' => 'masuk',
            'nominal' => $totalNominal,
            'user_id' => auth()->id(),
        ]);
    }
}
