<?php

namespace App\Http\Controllers;

use App\Models\JadwalRonda;
use App\Models\AnggotaRonda;
use App\Models\KehadiranRonda;
use App\Models\DendaRonda;
use App\Models\ActivityLog;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class KehadiranRondaController extends Controller
{
    public function index(JadwalRonda $ronda, Request $request)
    {
        $ronda->load('anggota.warga');

        // Default to current week
        $tanggal = $request->filled('tanggal')
            ? Carbon::parse($request->tanggal)
            : Carbon::now();

        // Get hari malam from tanggal (Senin = Malam Senin, etc)
        $hariMalam = $this->getHariMalam($tanggal);

        // Get anggota for this day
        $anggota = $ronda->anggota()
            ->where('hari_malam', $hariMalam)
            ->with(['warga', 'kehadiran' => function($q) use ($tanggal) {
                $q->whereDate('tanggal', $tanggal);
            }])
            ->orderBy('urutan')
            ->get();

        // Get all kehadiran for the week
        $startOfWeek = $tanggal->copy()->startOfWeek();
        $endOfWeek = $tanggal->copy()->endOfWeek();

        $kehadiranMingguan = KehadiranRonda::whereHas('anggotaRonda', function($q) use ($ronda) {
                $q->where('jadwal_ronda_id', $ronda->id);
            })
            ->whereBetween('tanggal', [$startOfWeek, $endOfWeek])
            ->with('anggotaRonda.warga')
            ->get()
            ->groupBy(function($item) {
                return $item->tanggal->format('Y-m-d');
            });

        return view('admin.ronda.kehadiran', compact('ronda', 'anggota', 'tanggal', 'hariMalam', 'kehadiranMingguan', 'startOfWeek', 'endOfWeek'));
    }

    public function store(Request $request, JadwalRonda $ronda)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'kehadiran' => 'required|array',
            'kehadiran.*.anggota_id' => 'required|exists:anggota_ronda,id',
            'kehadiran.*.status' => 'required|in:hadir,alpa,izin,sakit,pindah',
            'kehadiran.*.pindah_ke_tanggal' => 'nullable|date|after:today|required_if:kehadiran.*.status,pindah',
        ]);

        try {
            DB::beginTransaction();

            $tanggal = Carbon::parse($request->tanggal);
            $dendaNominal = Setting::get('nominal_denda_ronda', 10000);

            foreach ($request->kehadiran as $data) {
                $anggotaRonda = AnggotaRonda::find($data['anggota_id']);

                // Prepare kehadiran data
                $kehadiranData = [
                    'status' => $data['status'],
                    'waktu_hadir' => $data['status'] === 'hadir' ? now() : null,
                    'keterangan' => $data['keterangan'] ?? null,
                ];

                // Handle pindah jadwal
                if ($data['status'] === 'pindah') {
                    $kehadiranData['pindah_ke_tanggal'] = $data['pindah_ke_tanggal'] ?? null;
                    $kehadiranData['status_pengganti'] = 'belum';
                } else {
                    // Reset pindah fields if status is not pindah
                    $kehadiranData['pindah_ke_tanggal'] = null;
                    $kehadiranData['status_pengganti'] = null;
                }

                // Update or create kehadiran
                $kehadiran = KehadiranRonda::updateOrCreate(
                    [
                        'anggota_ronda_id' => $data['anggota_id'],
                        'tanggal' => $tanggal,
                    ],
                    $kehadiranData
                );

                // Auto-create denda if alpa or izin (tidak hadir dan tidak pindah jadwal)
                if (in_array($data['status'], ['alpa', 'izin'])) {
                    DendaRonda::firstOrCreate(
                        ['kehadiran_ronda_id' => $kehadiran->id],
                        [
                            'warga_id' => $anggotaRonda->warga_id,
                            'nominal' => $dendaNominal,
                            'status' => 'belum_bayar',
                        ]
                    );
                } else {
                    // Remove denda if status changed to hadir, sakit, or pindah
                    DendaRonda::where('kehadiran_ronda_id', $kehadiran->id)->delete();
                }
            }

            DB::commit();

            ActivityLog::log('kehadiran', "Input kehadiran ronda tanggal {$tanggal->format('d/m/Y')}", $ronda);

            return redirect()->route('ronda.kehadiran', ['ronda' => $ronda, 'tanggal' => $tanggal->format('Y-m-d')])
                ->with('success', 'Kehadiran berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error saving kehadiran: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menyimpan kehadiran.');
        }
    }

    private function getHariMalam(Carbon $tanggal): string
    {
        // Malam Senin = Minggu malam menuju Senin
        // Jadi jika tanggal = Senin, berarti malam Senin
        $dayMap = [
            1 => 'senin',    // Monday
            2 => 'selasa',   // Tuesday
            3 => 'rabu',     // Wednesday
            4 => 'kamis',    // Thursday
            5 => 'jumat',    // Friday
            6 => 'sabtu',    // Saturday
            0 => 'minggu',   // Sunday
        ];

        return $dayMap[$tanggal->dayOfWeek];
    }

    /**
     * Mark pindah jadwal (replacement duty) as completed
     */
    public function selesaikanPindah(KehadiranRonda $kehadiran)
    {
        if ($kehadiran->status !== 'pindah') {
            return back()->with('error', 'Status kehadiran bukan pindah jadwal.');
        }

        $kehadiran->update(['status_pengganti' => 'selesai']);

        ActivityLog::log('kehadiran', "Menandai pindah jadwal selesai untuk tanggal {$kehadiran->tanggal->format('d/m/Y')}", $kehadiran->anggotaRonda->warga);

        return back()->with('success', 'Pindah jadwal berhasil ditandai selesai.');
    }

    /**
     * Get list of pending pindah jadwal (replacement duties)
     */
    public function daftarPindah(Request $request)
    {
        $query = KehadiranRonda::where('status', 'pindah')
            ->with(['anggotaRonda.warga', 'anggotaRonda.jadwalRonda'])
            ->orderBy('pindah_ke_tanggal');

        if ($request->filled('status_pengganti')) {
            $query->where('status_pengganti', $request->status_pengganti);
        }

        $pindahList = $query->paginate(20);

        return view('admin.ronda.daftar-pindah', compact('pindahList'));
    }
}
