<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WargaController;
use App\Http\Controllers\KartuKeluargaController;
use App\Http\Controllers\IuranController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\KasController;
use App\Http\Controllers\KasKegiatanController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\BantuanController;
use App\Http\Controllers\DptController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\SensusController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Redirect root to dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Authenticated Routes
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Kependudukan
    Route::resource('warga', WargaController::class);
    Route::get('warga-export', [WargaController::class, 'export'])->name('warga.export');
    Route::post('warga-import', [WargaController::class, 'import'])->name('warga.import');
    Route::get('warga-template', [WargaController::class, 'downloadTemplate'])->name('warga.template');
    Route::post('warga/bulk-destroy', [WargaController::class, 'bulkDestroy'])->name('warga.bulkDestroy');
    Route::resource('kk', KartuKeluargaController::class);
    Route::get('kk-export', [KartuKeluargaController::class, 'export'])->name('kk.export');
    Route::post('kk-import', [KartuKeluargaController::class, 'import'])->name('kk.import');
    Route::get('kk-template', [KartuKeluargaController::class, 'downloadTemplate'])->name('kk.template');
    Route::post('kk/bulk-destroy', [KartuKeluargaController::class, 'bulkDestroy'])->name('kk.bulkDestroy');

    // Sensus
    Route::resource('sensus', SensusController::class);

    // Keuangan
    Route::resource('iuran', IuranController::class);
    Route::get('iuran-export', [IuranController::class, 'export'])->name('iuran.export');
    Route::post('iuran/bulk-destroy', [IuranController::class, 'bulkDestroy'])->name('iuran.bulkDestroy');
    Route::resource('pengeluaran', PengeluaranController::class);
    Route::get('pengeluaran-export', [PengeluaranController::class, 'export'])->name('pengeluaran.export');
    Route::post('pengeluaran/bulk-destroy', [PengeluaranController::class, 'bulkDestroy'])->name('pengeluaran.bulkDestroy');
    Route::get('/kas', [KasController::class, 'index'])->name('kas.index');

    // Kas Kegiatan & Transaksi
    Route::resource('kas-kegiatan', KasKegiatanController::class);
    Route::post('kas-kegiatan/{kas_kegiatan}/transaksi', [KasKegiatanController::class, 'storeTransaksi'])->name('kas-kegiatan.transaksi.store');
    Route::delete('kas-kegiatan/{kas_kegiatan}/transaksi/{transaksi}', [KasKegiatanController::class, 'destroyTransaksi'])->name('kas-kegiatan.transaksi.destroy');

    // Surat
    Route::resource('surat', SuratController::class);
    Route::post('/surat/{surat}/approve', [SuratController::class, 'approve'])->name('surat.approve');
    Route::post('surat/bulk-destroy', [SuratController::class, 'bulkDestroy'])->name('surat.bulkDestroy');

    // Bantuan
    Route::resource('bantuan', BantuanController::class);
    Route::get('bantuan-export', [BantuanController::class, 'export'])->name('bantuan.export');

    // DPT
    Route::get('/dpt', [DptController::class, 'index'])->name('dpt.index');
    Route::get('/dpt/export', [DptController::class, 'export'])->name('dpt.export');
    Route::get('/dpt/export-excel', [DptController::class, 'exportExcel'])->name('dpt.export.excel');

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export/{type}', [LaporanController::class, 'export'])->name('laporan.export');

    // Settings
    Route::get('/settings', [\App\Http\Controllers\SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [\App\Http\Controllers\SettingController::class, 'update'])->name('settings.update');
    Route::delete('/settings/delete-logo', [\App\Http\Controllers\SettingController::class, 'deleteLogo'])->name('settings.delete-logo');

    // Master Data Types
    Route::resource('jenis-iuran', \App\Http\Controllers\JenisIuranController::class);
    Route::resource('jenis-bantuan', \App\Http\Controllers\JenisBantuanController::class);

    // User Management (Superuser only)
    Route::resource('users', UserController::class);
});

require __DIR__ . '/auth.php';
