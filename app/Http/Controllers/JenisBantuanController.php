<?php

namespace App\Http\Controllers;

use App\Models\JenisBantuan;
use Illuminate\Http\Request;

class JenisBantuanController extends Controller
{
    public function index()
    {
        $jenisBantuan = JenisBantuan::all();
        return view('admin.jenis-bantuan.index', compact('jenisBantuan'));
    }

    public function create()
    {
        return view('admin.jenis-bantuan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:jenis_bantuan,nama',
            'keterangan' => 'nullable|string',
        ]);

        JenisBantuan::create($validated);

        return redirect()->route('jenis-bantuan.index')->with('success', 'Jenis Bantuan berhasil ditambahkan.');
    }

    public function edit(JenisBantuan $jenisBantuan)
    {
        return view('admin.jenis-bantuan.edit', compact('jenisBantuan'));
    }

    public function update(Request $request, JenisBantuan $jenisBantuan)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:jenis_bantuan,nama,' . $jenisBantuan->id,
            'keterangan' => 'nullable|string',
        ]);

        $jenisBantuan->update($validated);

        return redirect()->route('jenis-bantuan.index')->with('success', 'Jenis Bantuan berhasil diperbarui.');
    }

    public function destroy(JenisBantuan $jenisBantuan)
    {
        // We can allow deletion, but Bantuan table records using this name will remain (as string).
        // Or we could check. Since relation is not FK constraint (it's unlinked string in table vs master list),
        // we can just delete from master list.
        $jenisBantuan->delete();
        return redirect()->route('jenis-bantuan.index')->with('success', 'Jenis Bantuan dihapus.');
    }
}
