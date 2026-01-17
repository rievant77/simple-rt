<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class OrganigramController extends Controller
{
    public function index()
    {
        $settings = Setting::getGroup('surat');
        $generalSettings = Setting::getGroup('general');

        // Get saved organigram data or use default
        $organigramData = Setting::get('organigram_data', null);

        // Build default data from settings if no saved data
        if (!$organigramData) {
            $organigramData = json_encode([
                'name' => $settings['nama_penandatangan'] ?? 'Ketua RT',
                'title' => $settings['jabatan_penandatangan'] ?? 'Ketua RT',
                'children' => [
                    [
                        'name' => $settings['nama_wakil_rt'] ?? 'Wakil RT',
                        'title' => $settings['jabatan_wakil_rt'] ?? 'Wakil Ketua RT',
                    ],
                    [
                        'name' => 'Sekretaris',
                        'title' => 'Sekretaris RT',
                    ],
                    [
                        'name' => 'Bendahara',
                        'title' => 'Bendahara RT',
                    ],
                ],
            ]);
        }

        return view('admin.organigram.index', compact('organigramData', 'settings', 'generalSettings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'organigram_data' => 'required|json',
        ]);

        Setting::set('organigram_data', $request->organigram_data, 'string', 'general');

        return response()->json(['success' => true, 'message' => 'Struktur organisasi berhasil disimpan.']);
    }
}
