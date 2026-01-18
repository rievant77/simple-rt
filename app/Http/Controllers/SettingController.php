<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $suratSettings = Setting::getGroup('surat');
        $generalSettings = Setting::getGroup('general');
        $settings = array_merge($suratSettings, $generalSettings);

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        // Validate Request
        $validated = $request->validate([
            // General Settings
            'nama_rt' => 'required|string|max:50',
            'nama_rw' => 'required|string|max:50',
            'nama_kelurahan' => 'required|string|max:100',
            'nama_kecamatan' => 'required|string|max:100',
            'nama_kota' => 'required|string|max:100',
            'alamat_sekretariat' => 'required|string|max:255',

            // Signature & Style
            'nama_penandatangan' => 'required|string|max:255',
            'jabatan_penandatangan' => 'required|string|max:255',
            'nama_wakil_rt' => 'nullable|string|max:255',
            'jabatan_wakil_rt' => 'nullable|string|max:255',
            'font_type' => 'required|string',
            'font_size' => 'required|integer|min:10|max:16',
            'logo_size' => 'required|integer|min:40|max:120',
            'paper_size' => 'required|string|in:A4,Letter,Legal,F4',
            'format_nomor_surat' => 'nullable|string|max:100',
            'format_nomor_surat_publik' => 'nullable|string|max:100',
            'logo_surat' => 'nullable|image|max:2048',

            // Application Identity
            'app_name' => 'nullable|string|max:50',
            'app_alias' => 'nullable|string|max:10',
            'app_logo_login' => 'nullable|image|max:2048',
            'app_logo_sidebar' => 'nullable|image|max:2048',
            'app_favicon' => 'nullable|image|max:1024',

            // Ronda Settings
            'nominal_denda_ronda' => 'nullable|numeric|min:0',
        ]);

        // 定义 Settings Group Mapping
        // Text Settings
        $textSettings = [
            'surat' => [
                'nama_rt',
                'nama_rw',
                'nama_kelurahan',
                'nama_kecamatan',
                'nama_kota',
                'alamat_sekretariat',
                'nama_penandatangan',
                'jabatan_penandatangan',
                'nama_wakil_rt',
                'jabatan_wakil_rt',
                'font_type',
                'font_size',
                'logo_size',
                'paper_size',
                'format_nomor_surat',
                'format_nomor_surat_publik'
            ],
            'general' => [
                'app_name',
                'app_alias',
                'nominal_denda_ronda'
            ]
        ];

        // File Settings
        $fileSettings = [
            'logo_surat' => 'surat',
            'app_logo_login' => 'general',
            'app_logo_sidebar' => 'general',
            'app_favicon' => 'general'
        ];

        // Handle File Uploads
        foreach ($fileSettings as $key => $group) {
            if ($request->hasFile($key)) {
                // Delete old file
                $oldFile = Setting::get($key);
                if ($oldFile && file_exists(public_path($oldFile))) {
                    unlink(public_path($oldFile));
                }

                $file = $request->file($key);
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/settings'), $filename);
                $path = 'uploads/settings/' . $filename;
                Setting::set($key, $path, 'file', $group);
            }
        }

        // Save Text Settings
        foreach ($textSettings as $group => $keys) {
            foreach ($keys as $key) {
                if (isset($validated[$key])) {
                    Setting::set($key, $validated[$key], 'string', $group);
                }
            }
        }

        Setting::clearCache();

        return redirect()->route('settings.index')->with('success', 'Pengaturan surat berhasil disimpan.');
    }

    public function deleteLogo()
    {
        $logo = Setting::get('logo_surat');
        if ($logo && file_exists(public_path($logo))) {
            unlink(public_path($logo));
            Setting::set('logo_surat', null, 'file', 'surat');
        }

        return back()->with('success', 'Logo berhasil dihapus.');
    }
}
