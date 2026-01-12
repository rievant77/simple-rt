<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DaftarHadirController extends Controller
{
    /**
     * Display the attendance template builder
     */
    public function index()
    {
        return view('admin.daftar-hadir.index');
    }

    /**
     * Generate printable attendance template
     */
    public function generate(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal' => 'nullable|string|max:255',
            'tempat' => 'nullable|string|max:255',
            'kolom' => 'required|array|min:1',
            'kolom.*.nama' => 'required|string|max:100',
            'kolom.*.lebar' => 'required|integer|min:5|max:80',
            'jumlah_baris' => 'required|integer|min:1|max:100',
            'tinggi_baris' => 'required|integer|min:20|max:100',
        ]);

        return view('admin.daftar-hadir.print', [
            'judul' => $validated['judul'],
            'tanggal' => $validated['tanggal'] ?? '',
            'tempat' => $validated['tempat'] ?? '',
            'kolom' => $validated['kolom'],
            'jumlah_baris' => $validated['jumlah_baris'],
            'tinggi_baris' => $validated['tinggi_baris'],
        ]);
    }
}
