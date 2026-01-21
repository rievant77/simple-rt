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
use App\Http\Controllers\RolePermissionController;
use Illuminate\Support\Facades\Route;

// Redirect root to dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Authenticated Routes
Route::middleware(['auth', 'verified', 'sanitize', 'throttle.form'])->group(function () {
    // Dashboard - accessible by all authenticated users
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile - accessible by all authenticated users
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Laporan - accessible by all authenticated users
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export/{type}', [LaporanController::class, 'export'])->name('laporan.export');

    // Settings - accessible by all authenticated users
    Route::get('/settings', [\App\Http\Controllers\SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [\App\Http\Controllers\SettingController::class, 'update'])->name('settings.update');
    Route::delete('/settings/delete-logo', [\App\Http\Controllers\SettingController::class, 'deleteLogo'])->name('settings.delete-logo');

    // Organigram - accessible by all authenticated users
    Route::get('/organigram', [\App\Http\Controllers\OrganigramController::class, 'index'])->name('organigram.index');
    Route::put('/organigram', [\App\Http\Controllers\OrganigramController::class, 'update'])->name('organigram.update');

    // Notifications - accessible by all authenticated users
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/dropdown', [\App\Http\Controllers\NotificationController::class, 'dropdown'])->name('notifications.dropdown');
    Route::post('/notifications/{notification}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::get('/notifications/unread-count', [\App\Http\Controllers\NotificationController::class, 'getUnreadCount'])->name('notifications.unread-count');
    Route::delete('/notifications/{notification}', [\App\Http\Controllers\NotificationController::class, 'destroy'])->name('notifications.destroy');

    // =============================================
    // KEPENDUDUKAN - requires manage_warga permission
    // =============================================
    Route::middleware(['permission:manage_warga'])->group(function () {
        // Warga
        Route::resource('warga', WargaController::class);
        Route::get('warga-export', [WargaController::class, 'export'])->name('warga.export');
        Route::post('warga-import', [WargaController::class, 'import'])->name('warga.import');
        Route::get('warga-template', [WargaController::class, 'downloadTemplate'])->name('warga.template');
        Route::post('warga/bulk-destroy', [WargaController::class, 'bulkDestroy'])->name('warga.bulkDestroy');

        // Kartu Keluarga
        Route::resource('kk', KartuKeluargaController::class);
        Route::get('kk-export', [KartuKeluargaController::class, 'export'])->name('kk.export');
        Route::post('kk-import', [KartuKeluargaController::class, 'import'])->name('kk.import');
        Route::get('kk-template', [KartuKeluargaController::class, 'downloadTemplate'])->name('kk.template');
        Route::post('kk/bulk-destroy', [KartuKeluargaController::class, 'bulkDestroy'])->name('kk.bulkDestroy');

        // Kelompok Rentan
        Route::resource('kelompok-rentan', \App\Http\Controllers\KelompokRentanController::class);

        // Sensus
        Route::resource('sensus', SensusController::class);
        Route::post('sensus/bulk-destroy', [SensusController::class, 'bulkDestroy'])->name('sensus.bulkDestroy');

        // DPT
        Route::get('/dpt', [DptController::class, 'index'])->name('dpt.index');
        Route::get('/dpt/export', [DptController::class, 'export'])->name('dpt.export');
        Route::get('/dpt/export-excel', [DptController::class, 'exportExcel'])->name('dpt.export.excel');

        // Bantuan Sosial
        Route::resource('bantuan', BantuanController::class);
        Route::get('bantuan-export', [BantuanController::class, 'export'])->name('bantuan.export');
        Route::post('bantuan/bulk-destroy', [BantuanController::class, 'bulkDestroy'])->name('bantuan.bulkDestroy');

        // Master Jenis Bantuan
        Route::resource('jenis-bantuan', \App\Http\Controllers\JenisBantuanController::class);

        // Jadwal Ronda
        Route::resource('ronda', \App\Http\Controllers\JadwalRondaController::class);
        Route::get('ronda/{ronda}/print', [\App\Http\Controllers\JadwalRondaController::class, 'print'])->name('ronda.print');
        Route::get('ronda/{ronda}/kehadiran', [\App\Http\Controllers\KehadiranRondaController::class, 'index'])->name('ronda.kehadiran');
        Route::post('ronda/{ronda}/kehadiran', [\App\Http\Controllers\KehadiranRondaController::class, 'store'])->name('ronda.kehadiran.store');

        // Denda Ronda
        Route::get('denda-ronda', [\App\Http\Controllers\DendaRondaController::class, 'index'])->name('denda-ronda.index');
        Route::put('denda-ronda/{denda}', [\App\Http\Controllers\DendaRondaController::class, 'update'])->name('denda-ronda.update');
        Route::post('denda-ronda/bayar-massal', [\App\Http\Controllers\DendaRondaController::class, 'bayarMassal'])->name('denda-ronda.bayar-massal');
    });

    // =============================================
    // KEUANGAN - requires manage_keuangan permission
    // =============================================
    Route::middleware(['permission:manage_keuangan'])->group(function () {
        // Iuran
        Route::resource('iuran', IuranController::class);
        Route::get('iuran-export', [IuranController::class, 'export'])->name('iuran.export');
        Route::get('iuran-export-pdf', [IuranController::class, 'exportPdf'])->name('iuran.exportPdf');
        Route::get('iuran-rekap-mingguan', [IuranController::class, 'exportRekapMingguan'])->name('iuran.rekapMingguan');
        Route::post('iuran/bulk-destroy', [IuranController::class, 'bulkDestroy'])->name('iuran.bulkDestroy');

        // Pengeluaran
        Route::resource('pengeluaran', PengeluaranController::class);
        Route::get('pengeluaran-export', [PengeluaranController::class, 'export'])->name('pengeluaran.export');
        Route::post('pengeluaran/bulk-destroy', [PengeluaranController::class, 'bulkDestroy'])->name('pengeluaran.bulkDestroy');

        // Kas
        Route::get('/kas', [KasController::class, 'index'])->name('kas.index');

        // Kas Kegiatan & Transaksi
        Route::resource('kas-kegiatan', KasKegiatanController::class);
        Route::post('kas-kegiatan/{kas_kegiatan}/transaksi', [KasKegiatanController::class, 'storeTransaksi'])->name('kas-kegiatan.transaksi.store');
        Route::delete('kas-kegiatan/{kas_kegiatan}/transaksi/{transaksi}', [KasKegiatanController::class, 'destroyTransaksi'])->name('kas-kegiatan.transaksi.destroy');

        // Master Jenis Iuran
        Route::resource('jenis-iuran', \App\Http\Controllers\JenisIuranController::class);

        // Laporan Keuangan
        Route::get('laporan/keuangan', [\App\Http\Controllers\LaporanKeuanganController::class, 'index'])->name('laporan.keuangan.index');
        Route::get('laporan/keuangan/tunggakan', [\App\Http\Controllers\LaporanKeuanganController::class, 'tunggakan'])->name('laporan.keuangan.tunggakan');
        Route::get('laporan/keuangan/export-pdf', [\App\Http\Controllers\LaporanKeuanganController::class, 'exportPdf'])->name('laporan.keuangan.export-pdf');
        Route::get('laporan/keuangan/chart-data', [\App\Http\Controllers\LaporanKeuanganController::class, 'chartData'])->name('laporan.keuangan.chart-data');
    });

    // =============================================
    // SURAT - requires manage_surat permission
    // =============================================
    Route::middleware(['permission:manage_surat'])->group(function () {
        Route::resource('surat', SuratController::class);
        Route::get('surat/{surat}/print', [SuratController::class, 'print'])->name('surat.print');
        Route::post('surat/bulk-destroy', [SuratController::class, 'bulkDestroy'])->name('surat.bulkDestroy');

        // Template Berita Acara
        Route::resource('template-berita-acara', \App\Http\Controllers\TemplateBeritaAcaraController::class);
        Route::post('template-berita-acara/{templateBeritaAcara}/duplicate', [\App\Http\Controllers\TemplateBeritaAcaraController::class, 'duplicate'])->name('template-berita-acara.duplicate');

        // Template Daftar Hadir
        Route::get('daftar-hadir', [\App\Http\Controllers\DaftarHadirController::class, 'index'])->name('daftar-hadir.index');
        Route::post('daftar-hadir/generate', [\App\Http\Controllers\DaftarHadirController::class, 'generate'])->name('daftar-hadir.generate');
    });

    // Approve Surat - requires approve_surat permission
    Route::middleware(['permission:approve_surat'])->group(function () {
        Route::post('/surat/{surat}/approve', [SuratController::class, 'approve'])->name('surat.approve');
    });

    // =============================================
    // USER MANAGEMENT - requires manage_users permission
    // =============================================
    Route::middleware(['permission:manage_users'])->group(function () {
        Route::resource('users', UserController::class);
        Route::get('role-permissions', [RolePermissionController::class, 'index'])->name('role-permissions.index');
        Route::put('role-permissions', [RolePermissionController::class, 'update'])->name('role-permissions.update');

        // Activity Logs
        Route::get('activity-logs', [\App\Http\Controllers\ActivityLogController::class, 'index'])->name('activity-logs.index');
        Route::get('activity-logs/{activityLog}', [\App\Http\Controllers\ActivityLogController::class, 'show'])->name('activity-logs.show');
        Route::delete('activity-logs/{activityLog}', [\App\Http\Controllers\ActivityLogController::class, 'destroy'])->name('activity-logs.destroy');
    });
});

require __DIR__ . '/auth.php';
