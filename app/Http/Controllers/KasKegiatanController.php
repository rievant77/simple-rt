<?php

namespace App\Http\Controllers;

use App\Models\KasKegiatan;
use App\Models\TransaksiKegiatan;
use Illuminate\Http\Request;

class KasKegiatanController extends Controller
{
    public function index()
    {
        $kegiatan = KasKegiatan::withCount('transaksi')
            ->orderBy('status', 'asc') // Aktif first
            ->orderBy('tanggal_mulai', 'desc')
            ->paginate(10);

        return view('admin.kas-kegiatan.index', compact('kegiatan'));
    }

    public function create()
    {
        return view('admin.kas-kegiatan.create');
    }

    public function store(Request $request)
    {
        $request->merge([
            'saldo_awal' => $this->normalizeCurrency($request->saldo_awal),
        ]);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'saldo_awal' => 'required|numeric|min:0',
        ]);

        $validated['status'] = 'aktif';

        KasKegiatan::create($validated);

        return redirect()->route('kas-kegiatan.index')->with('success', 'Kegiatan baru berhasil dibuat.');
    }

    public function show(KasKegiatan $kasKegiatan)
    {
        $transaksi = $kasKegiatan->transaksi()
            ->with('user')
            ->orderBy('tanggal', 'desc')
            ->paginate(15);

        return view('admin.kas-kegiatan.show', compact('kasKegiatan', 'transaksi'));
    }

    public function edit(KasKegiatan $kasKegiatan)
    {
        return view('admin.kas-kegiatan.edit', compact('kasKegiatan'));
    }

    public function update(Request $request, KasKegiatan $kasKegiatan)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:aktif,selesai,dibatalkan',
        ]);

        $kasKegiatan->update($validated);

        return redirect()->route('kas-kegiatan.index')->with('success', 'Data kegiatan berhasil diperbarui.');
    }

    public function destroy(KasKegiatan $kasKegiatan)
    {
        $kasKegiatan->delete();
        return redirect()->route('kas-kegiatan.index')->with('success', 'Kegiatan berhasil dihapus.');
    }

    // Custom Transaction Methods
    public function storeTransaksi(Request $request, KasKegiatan $kasKegiatan)
    {
        $request->merge([
            'nominal' => $this->normalizeCurrency($request->nominal),
        ]);

        $validated = $request->validate([
            'jenis' => 'required|in:masuk,keluar',
            'nominal' => 'required|numeric|min:0',
            'keterangan' => 'required|string|max:255',
            'tanggal' => 'required|date',
        ]);

        $validated['user_id'] = auth()->id();

        $kasKegiatan->transaksi()->create($validated);

        return redirect()->route('kas-kegiatan.show', $kasKegiatan)->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function destroyTransaksi(KasKegiatan $kasKegiatan, TransaksiKegiatan $transaksi)
    {
        $transaksi->delete();
        return redirect()->route('kas-kegiatan.show', $kasKegiatan)->with('success', 'Transaksi berhasil dihapus.');
    }
}
