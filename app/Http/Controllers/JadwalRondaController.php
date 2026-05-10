<?php

namespace App\Http\Controllers;

use App\Models\JadwalRonda;
use App\Models\AnggotaRonda;
use App\Models\Warga;
use App\Models\ActivityLog;
use App\Http\Requests\JadwalRondaStoreRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class JadwalRondaController extends Controller
{
    protected $hariList = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'];

    public function index(Request $request)
    {
        $query = JadwalRonda::with('creator')
            ->withCount('anggota');

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $jadwal = $query->orderBy('periode_mulai', 'desc')->paginate(10)->withQueryString();
        
        if ($request->ajax()) {
            return view('admin.ronda.partials.table', compact('jadwal'));
        }

        return view('admin.ronda.index', compact('jadwal'));
    }

    public function create()
    {
        $warga = Warga::where('status_tinggal', 'tetap')
            ->where('jenis_kelamin', 'L')
            ->whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 17 AND 60')
            ->orderBy('nama')
            ->get();

        $hariList = $this->hariList;

        return view('admin.ronda.create', compact('warga', 'hariList'));
    }

    public function store(JadwalRondaStoreRequest $request)
    {
        try {
            DB::beginTransaction();

            $validated = $request->validated();
            $validated['created_by'] = auth()->id();
            $validated['waktu_mulai'] = $validated['waktu_mulai'] ?? '22:00';
            $validated['waktu_selesai'] = $validated['waktu_selesai'] ?? '05:00';

            $jadwal = JadwalRonda::create($validated);

            // Save anggota per hari
            if ($request->has('anggota')) {
                foreach ($request->anggota as $hari => $wargaIds) {
                    $urutan = 1;
                    foreach ($wargaIds as $key => $wargaId) {
                        if ($wargaId) {
                            AnggotaRonda::create([
                                'jadwal_ronda_id' => $jadwal->id,
                                'warga_id' => $wargaId,
                                'hari_malam' => $hari,
                                'urutan' => $urutan,
                            ]);
                            $urutan++;
                        }
                    }
                }
            }

            DB::commit();

            ActivityLog::logCreate($jadwal, "Membuat jadwal ronda: {$jadwal->nama}");

            return redirect()->route('ronda.show', $jadwal)
                ->with('success', 'Jadwal ronda berhasil dibuat.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error storing jadwal ronda: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan jadwal ronda.');
        }
    }

    public function show(JadwalRonda $ronda)
    {
        $ronda->load(['anggota.warga', 'creator']);
        $jadwalPerHari = $ronda->getJadwalPerHari();
        $hariList = $this->hariList;

        return view('admin.ronda.show', compact('ronda', 'jadwalPerHari', 'hariList'));
    }

    public function edit(JadwalRonda $ronda)
    {
        $ronda->load('anggota.warga');

        $warga = Warga::where('status_tinggal', 'tetap')
            ->where('jenis_kelamin', 'L')
            ->whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 17 AND 60')
            ->orderBy('nama')
            ->get();

        $hariList = $this->hariList;

        // Prepare existing anggota data
        $existingAnggota = [];
        foreach ($this->hariList as $hari) {
            $existingAnggota[$hari] = $ronda->anggota
                ->where('hari_malam', $hari)
                ->sortBy('urutan')
                ->values();
        }

        return view('admin.ronda.edit', compact('ronda', 'warga', 'hariList', 'existingAnggota'));
    }

    public function update(JadwalRondaStoreRequest $request, JadwalRonda $ronda)
    {
        try {
            DB::beginTransaction();

            $oldValues = $ronda->toArray();
            $validated = $request->validated();

            $ronda->update($validated);

            // Delete old anggota and recreate
            $ronda->anggota()->delete();

            if ($request->has('anggota')) {
                foreach ($request->anggota as $hari => $wargaIds) {
                    $urutan = 1;
                    foreach ($wargaIds as $key => $wargaId) {
                        if ($wargaId) {
                            AnggotaRonda::create([
                                'jadwal_ronda_id' => $ronda->id,
                                'warga_id' => $wargaId,
                                'hari_malam' => $hari,
                                'urutan' => $urutan,
                            ]);
                            $urutan++;
                        }
                    }
                }
            }

            DB::commit();

            ActivityLog::logUpdate($ronda, $oldValues, "Memperbarui jadwal ronda: {$ronda->nama}");

            return redirect()->route('ronda.show', $ronda)
                ->with('success', 'Jadwal ronda berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating jadwal ronda: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat memperbarui jadwal ronda.');
        }
    }

    public function destroy(JadwalRonda $ronda)
    {
        try {
            ActivityLog::logDelete($ronda, "Menghapus jadwal ronda: {$ronda->nama}");
            $ronda->delete();

            return redirect()->route('ronda.index')
                ->with('success', 'Jadwal ronda berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('Error deleting jadwal ronda: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menghapus jadwal ronda.');
        }
    }

    public function print(JadwalRonda $ronda)
    {
        $ronda->load('anggota.warga');
        $jadwalPerHari = $ronda->getJadwalPerHari();
        $hariList = $this->hariList;

        // Get settings from both groups
        $suratSettings = \App\Models\Setting::getGroup('surat');
        $generalSettings = \App\Models\Setting::getGroup('general');
        $settings = array_merge($suratSettings, $generalSettings);

        $pdf = Pdf::loadView('admin.ronda.print', compact('ronda', 'jadwalPerHari', 'hariList', 'settings'));
        $pdf->setPaper('A4', 'portrait');

        ActivityLog::log('print', "Mencetak jadwal ronda: {$ronda->nama}", $ronda);

        return $pdf->stream('jadwal-ronda-' . $ronda->id . '.pdf');
    }
}
