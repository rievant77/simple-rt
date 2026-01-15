<?php

namespace App\Http\Controllers;

use App\Models\KelompokRentan;
use App\Models\Warga;
use Illuminate\Http\Request;
use Carbon\Carbon;

class KelompokRentanController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'balita');

        // Data dari tabel kelompok_rentan
        $balitaBaru = KelompokRentan::with('warga')
            ->balita()
            ->active()
            ->latest('tanggal_pendaftaran')
            ->get();

        $ibuHamil = KelompokRentan::with('warga')
            ->ibuHamil()
            ->active()
            ->latest('tanggal_pendaftaran')
            ->get();

        $disabilitasBaru = KelompokRentan::with('warga')
            ->disabilitas()
            ->active()
            ->latest('tanggal_pendaftaran')
            ->get();

        // Data dari tabel warga
        $balitaWarga = Warga::whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) <= 5')
            ->where('status_kependudukan', 'aktif')
            ->orderBy('tanggal_lahir', 'desc')
            ->get();

        $lansiaWarga = Warga::whereRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) >= 60')
            ->where('status_kependudukan', 'aktif')
            ->orderBy('tanggal_lahir', 'asc')
            ->get();

        $disabilitasWarga = Warga::where('is_disabilitas', true)
            ->where('status_kependudukan', 'aktif')
            ->orderBy('nama')
            ->get();

        // Janda/Duda dari tabel warga
        $jandaDudaWarga = Warga::where('is_janda_duda', true)
            ->where('status_kependudukan', 'aktif')
            ->orderBy('nama')
            ->get();

        // Hitung total
        $counts = [
            'balita' => $balitaBaru->count() + $balitaWarga->count(),
            'ibu_hamil' => $ibuHamil->count(),
            'lansia' => $lansiaWarga->count(),
            'disabilitas' => $disabilitasBaru->count() + $disabilitasWarga->count(),
            'janda_duda' => $jandaDudaWarga->count(),
        ];

        return view('admin.kelompok-rentan.index', compact(
            'tab',
            'balitaBaru',
            'ibuHamil',
            'disabilitasBaru',
            'balitaWarga',
            'lansiaWarga',
            'disabilitasWarga',
            'jandaDudaWarga',
            'counts'
        ));
    }

    public function create(Request $request)
    {
        $jenis = $request->get('jenis', 'balita_baru_lahir');
        $wargaList = Warga::where('status_kependudukan', 'aktif')
            ->orderBy('nama')
            ->get();

        return view('admin.kelompok-rentan.create', compact('jenis', 'wargaList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis' => 'required|in:balita_baru_lahir,ibu_hamil,disabilitas',
            'warga_id' => 'nullable|exists:warga,id',
            'nama' => 'required_without:warga_id|nullable|string|max:255',
            'jenis_kelamin' => 'nullable|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'nama_ibu' => 'nullable|string|max:255',
            'nama_ayah' => 'nullable|string|max:255',
            'alamat' => 'nullable|string|max:500',
            'no_hp_keluarga' => 'nullable|string|max:20',
            'tanggal_hpht' => 'nullable|date',
            'perkiraan_lahir' => 'nullable|date',
            'status_kehamilan' => 'nullable|in:hamil,melahirkan,keguguran',
            'jenis_disabilitas' => 'nullable|string|max:255',
            'keterangan_disabilitas' => 'nullable|string',
            'catatan' => 'nullable|string',
        ]);

        $validated['tanggal_pendaftaran'] = now()->toDateString();
        $validated['is_active'] = true;

        // Hitung perkiraan lahir jika ada HPHT
        if (!empty($validated['tanggal_hpht']) && empty($validated['perkiraan_lahir'])) {
            $validated['perkiraan_lahir'] = Carbon::parse($validated['tanggal_hpht'])->addDays(280)->toDateString();
        }

        KelompokRentan::create($validated);

        // SYNC: Jika jenis disabilitas dan terhubung ke Warga, update data Warga
        if ($validated['jenis'] === 'disabilitas' && !empty($validated['warga_id'])) {
            $warga = Warga::find($validated['warga_id']);
            if ($warga) {
                $warga->update([
                    'is_disabilitas' => true,
                    'jenis_disabilitas' => $validated['jenis_disabilitas'] ?? $warga->jenis_disabilitas
                ]);
            }
        }

        $tabRedirect = match ($validated['jenis']) {
            'balita_baru_lahir' => 'balita',
            'ibu_hamil' => 'ibu_hamil',
            'disabilitas' => 'disabilitas',
            default => 'balita',
        };

        return redirect()->route('kelompok-rentan.index', ['tab' => $tabRedirect])
            ->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit(KelompokRentan $kelompokRentan)
    {
        $wargaList = Warga::where('status_kependudukan', 'aktif')
            ->orderBy('nama')
            ->get();

        return view('admin.kelompok-rentan.edit', compact('kelompokRentan', 'wargaList'));
    }

    public function update(Request $request, KelompokRentan $kelompokRentan)
    {
        $validated = $request->validate([
            'jenis' => 'required|in:balita_baru_lahir,ibu_hamil,disabilitas',
            'warga_id' => 'nullable|exists:warga,id',
            'nama' => 'required_without:warga_id|nullable|string|max:255',
            'jenis_kelamin' => 'nullable|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'nama_ibu' => 'nullable|string|max:255',
            'nama_ayah' => 'nullable|string|max:255',
            'alamat' => 'nullable|string|max:500',
            'no_hp_keluarga' => 'nullable|string|max:20',
            'tanggal_hpht' => 'nullable|date',
            'perkiraan_lahir' => 'nullable|date',
            'status_kehamilan' => 'nullable|in:hamil,melahirkan,keguguran',
            'jenis_disabilitas' => 'nullable|string|max:255',
            'keterangan_disabilitas' => 'nullable|string',
            'catatan' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        // Hitung perkiraan lahir jika ada HPHT
        if (!empty($validated['tanggal_hpht']) && empty($validated['perkiraan_lahir'])) {
            $validated['perkiraan_lahir'] = Carbon::parse($validated['tanggal_hpht'])->addDays(280)->toDateString();
        }

        $kelompokRentan->update($validated);

        // SYNC: Jika jenis disabilitas dan terhubung ke Warga, update data Warga
        if ($validated['jenis'] === 'disabilitas' && !empty($validated['warga_id'])) {
            $warga = Warga::find($validated['warga_id']);
            if ($warga) {
                $warga->update([
                    'is_disabilitas' => true,
                    'jenis_disabilitas' => $validated['jenis_disabilitas'] ?? $warga->jenis_disabilitas
                ]);
            }
        }

        $tabRedirect = match ($validated['jenis']) {
            'balita_baru_lahir' => 'balita',
            'ibu_hamil' => 'ibu_hamil',
            'disabilitas' => 'disabilitas',
            default => 'balita',
        };

        return redirect()->route('kelompok-rentan.index', ['tab' => $tabRedirect])
            ->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(KelompokRentan $kelompokRentan)
    {
        $tab = match ($kelompokRentan->jenis) {
            'balita_baru_lahir' => 'balita',
            'ibu_hamil' => 'ibu_hamil',
            'disabilitas' => 'disabilitas',
            default => 'balita',
        };

        $kelompokRentan->delete();

        return redirect()->route('kelompok-rentan.index', ['tab' => $tab])
            ->with('success', 'Data berhasil dihapus.');
    }
}
