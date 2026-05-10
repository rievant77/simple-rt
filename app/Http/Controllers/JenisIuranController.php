<?php

namespace App\Http\Controllers;

use App\Models\JenisIuran;
use Illuminate\Http\Request;

class JenisIuranController extends Controller
{
    public function index()
    {
        $jenisIuran = JenisIuran::all();
        return view('admin.jenis-iuran.index', compact('jenisIuran'));
    }

    public function create()
    {
        return view('admin.jenis-iuran.create');
    }

    public function store(Request $request)
    {
        $request->merge([
            'nominal' => $this->normalizeCurrency($request->nominal),
        ]);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nominal' => 'required|numeric|min:0',
            'periode' => 'required|in:bulan,minggu,hari',
            'deskripsi' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        // Handle checkbox default
        $validated['is_active'] = $request->has('is_active');

        JenisIuran::create($validated);

        return redirect()->route('jenis-iuran.index')->with('success', 'Jenis Iuran berhasil ditambahkan.');
    }

    public function edit(JenisIuran $jenisIuran)
    {
        return view('admin.jenis-iuran.edit', compact('jenisIuran'));
    }

    public function update(Request $request, JenisIuran $jenisIuran)
    {
        $request->merge([
            'nominal' => $this->normalizeCurrency($request->nominal),
        ]);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nominal' => 'required|numeric|min:0',
            'periode' => 'required|in:bulan,minggu',
            'deskripsi' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $jenisIuran->update($validated);

        return redirect()->route('jenis-iuran.index')->with('success', 'Jenis Iuran berhasil diperbarui.');
    }

    public function destroy(JenisIuran $jenisIuran)
    {
        // Optional: Check if used in Iuran table before deleting to prevent orphan data
        if ($jenisIuran->iuran()->exists()) {
            return back()->with('error', 'Tidak dapat menghapus jenis ini karena sedang digunakan oleh data Iuran.');
        }

        $jenisIuran->delete();
        return redirect()->route('jenis-iuran.index')->with('success', 'Jenis Iuran dihapus.');
    }
}
