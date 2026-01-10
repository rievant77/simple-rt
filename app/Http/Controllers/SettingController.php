<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::getSuratSettings();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_rt' => 'required|string|max:50',
            'nama_rw' => 'required|string|max:50',
            'nama_kelurahan' => 'required|string|max:100',
            'nama_kecamatan' => 'required|string|max:100',
            'nama_kota' => 'required|string|max:100',
            'alamat_sekretariat' => 'required|string|max:255',
            'nama_penandatangan' => 'required|string|max:255',
            'jabatan_penandatangan' => 'required|string|max:255',
            'font_type' => 'required|string',
            'font_size' => 'required|integer|min:10|max:16',
            'logo_size' => 'required|integer|min:40|max:120',
            'paper_size' => 'required|string|in:A4,Letter,Legal,F4',
            'paper_size' => 'required|string|in:A4,Letter,Legal,F4',
            'format_nomor_surat' => 'nullable|string|max:100',
            'format_nomor_surat_publik' => 'nullable|string|max:100',
            'logo_surat' => 'nullable|image|max:2048',
        ]);

        // Handle logo upload
        if ($request->hasFile('logo_surat')) {
            // Delete old logo if exists
            $oldLogo = Setting::get('logo_surat');
            if ($oldLogo) {
                Storage::disk('public')->delete($oldLogo);
            }

            $path = $request->file('logo_surat')->store('settings', 'public');
            Setting::set('logo_surat', $path, 'file', 'surat');
        }

        // Save text settings
        $textSettings = ['nama_rt', 'nama_rw', 'nama_kelurahan', 'nama_kecamatan', 'nama_kota', 'alamat_sekretariat', 'nama_penandatangan', 'jabatan_penandatangan', 'font_type', 'font_size', 'logo_size', 'paper_size', 'format_nomor_surat', 'format_nomor_surat_publik'];

        foreach ($textSettings as $key) {
            Setting::set($key, $validated[$key], 'string', 'surat');
        }

        Setting::clearCache();

        return redirect()->route('settings.index')->with('success', 'Pengaturan surat berhasil disimpan.');
    }

    public function deleteLogo()
    {
        $logo = Setting::get('logo_surat');
        if ($logo) {
            Storage::disk('public')->delete($logo);
            Setting::set('logo_surat', null, 'file', 'surat');
        }

        return back()->with('success', 'Logo berhasil dihapus.');
    }
}
