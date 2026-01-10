<?php

use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Warga;
use App\Models\KartuKeluarga;
use App\Models\Surat;
use App\Models\Iuran;
use App\Models\JenisIuran;
use App\Models\Pengeluaran;
use App\Models\KasKegiatan;
use App\Models\Bantuan;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

// Login as super admin to access all views
$user = User::first();
if (!$user) {
    die("No user found. Please seed database.\n");
}
Auth::login($user);

$viewsToCheck = [
    'admin.dashboard' => [],
    'admin.warga.index' => ['warga' => Warga::paginate(1)],
    'admin.warga.create' => ['kartuKeluarga' => KartuKeluarga::all()],
    'admin.warga.edit' => ['warga' => Warga::first() ?? new Warga(), 'kartuKeluarga' => KartuKeluarga::all()],
    // 'admin.warga.show' => ['warga' => Warga::first() ?? new Warga()], // Might fail if no relations

    'admin.kk.index' => ['kartuKeluarga' => KartuKeluarga::paginate(1)],
    'admin.kk.create' => [],
    'admin.kk.edit' => ['kk' => KartuKeluarga::first() ?? new KartuKeluarga()],
    // 'admin.kk.show' => ['kk' => KartuKeluarga::first() ?? new KartuKeluarga()],

    'admin.surat.index' => ['surat' => Surat::paginate(1)],
    'admin.surat.create' => ['warga' => Warga::all()],
    // 'admin.surat.edit' => ['surat' => Surat::first() ?? new Surat()],
    // 'admin.surat.show' => ['surat' => Surat::first() ?? new Surat(), 'settings' => []],

    'admin.iuran.index' => [
        'iuran' => Iuran::paginate(1),
        'jenisIuran' => JenisIuran::all(),
        'bulan' => 1,
        'tahun' => 2024,
        'totalKK' => 10,
        'lunas' => 5,
        'belumBayar' => 5,
        'totalPemasukan' => 100000
    ],
    'admin.iuran.create' => ['kartuKeluarga' => KartuKeluarga::all(), 'jenisIuran' => JenisIuran::all(), 'selectedKK' => null],
    // 'admin.iuran.edit' => ['iuran' => Iuran::first() ?? new Iuran(), 'kartuKeluarga' => KartuKeluarga::all(), 'jenisIuran' => JenisIuran::all()],

    'admin.pengeluaran.index' => [
        'pengeluaran' => Pengeluaran::paginate(1),
        'bulan' => 1,
        'tahun' => 2024,
        'totalPengeluaran' => 50000
    ],
    'admin.pengeluaran.create' => [],
    // 'admin.pengeluaran.edit' => ['pengeluaran' => Pengeluaran::first() ?? new Pengeluaran()],

    'admin.bantuan.index' => ['bantuan' => Bantuan::paginate(1), 'jenisBantuan' => \App\Models\JenisBantuan::all()],
    'admin.bantuan.create' => ['jenisBantuan' => \App\Models\JenisBantuan::all()],
    // 'admin.bantuan.edit' => ['bantuan' => Bantuan::first() ?? new Bantuan(), 'jenisBantuan' => \App\Models\JenisBantuan::all()],
    // 'admin.bantuan.show' => ['bantuan' => Bantuan::first() ?? new Bantuan()],

    'admin.jenis-iuran.index' => ['jenisIuran' => JenisIuran::all()],
    'admin.jenis-iuran.create' => [],
    // 'admin.jenis-iuran.edit' => ['jenisIuran' => JenisIuran::first() ?? new JenisIuran()],

    'admin.jenis-bantuan.index' => ['jenisBantuan' => \App\Models\JenisBantuan::all()],
    'admin.jenis-bantuan.create' => [],
    // 'admin.jenis-bantuan.edit' => ['jenisBantuan' => \App\Models\JenisBantuan::first() ?? new \App\Models\JenisBantuan()],
];

echo "Checking views...\n";

foreach ($viewsToCheck as $viewName => $data) {
    echo "Checking {$viewName}... ";
    try {
        // Mock data validation: Only check if data dependencies exist in DB
        // If DB is empty, some views might fail on valid logic (e.g. $model->relation).
        // We assume seed data exists.

        $rendered = View::make($viewName, $data)->render();
        echo "OK\n";
    } catch (\Exception $e) {
        echo "FAILED\n";
        echo "Error: " . $e->getMessage() . "\n";
        // echo "Trace: " . $e->getTraceAsString() . "\n";
    }
}
