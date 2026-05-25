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
    Route::get('/laporan/export/{type}/{format}', [LaporanController::class, 'export'])->name('laporan.export');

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
    // KEPENDUDUKAN - View and Manage permissions
    // =============================================
    // IMPORTANT: Create routes MUST be defined BEFORE show routes with {param}
    // Otherwise 'create' will be treated as a parameter value

    // Warga routes
    Route::middleware(['permission:manage_warga'])->group(function () {
        Route::get('warga/create', [WargaController::class, 'create'])->name('warga.create');
        Route::post('warga', [WargaController::class, 'store'])->name('warga.store');
        Route::get('warga/{warga}/edit', [WargaController::class, 'edit'])->name('warga.edit');
        Route::put('warga/{warga}', [WargaController::class, 'update'])->name('warga.update');
        Route::delete('warga/{warga}', [WargaController::class, 'destroy'])->name('warga.destroy');
        Route::get('warga-export', [WargaController::class, 'export'])->name('warga.export');
        Route::get('warga-export-pdf', [WargaController::class, 'exportPdf'])->name('warga.exportPdf');
        Route::post('warga-import', [WargaController::class, 'import'])->name('warga.import');
        Route::get('warga-template', [WargaController::class, 'downloadTemplate'])->name('warga.template');
        Route::post('warga/bulk-destroy', [WargaController::class, 'bulkDestroy'])->name('warga.bulkDestroy');
    });
    Route::middleware(['permission:view_warga'])->group(function () {
        Route::get('warga', [WargaController::class, 'index'])->name('warga.index');
        Route::get('warga/check-nik', [WargaController::class, 'checkNik'])->name('warga.check-nik');
        Route::get('warga/{warga}', [WargaController::class, 'show'])->name('warga.show');
    });

    // Kartu Keluarga routes
    Route::middleware(['permission:manage_warga'])->group(function () {
        Route::get('kk/create', [KartuKeluargaController::class, 'create'])->name('kk.create');
        Route::post('kk', [KartuKeluargaController::class, 'store'])->name('kk.store');
        Route::get('kk/{kk}/edit', [KartuKeluargaController::class, 'edit'])->name('kk.edit');
        Route::put('kk/{kk}', [KartuKeluargaController::class, 'update'])->name('kk.update');
        Route::delete('kk/{kk}', [KartuKeluargaController::class, 'destroy'])->name('kk.destroy');
        Route::get('kk-export', [KartuKeluargaController::class, 'export'])->name('kk.export');
        Route::get('kk-export-pdf', [KartuKeluargaController::class, 'exportPdf'])->name('kk.exportPdf');
        Route::post('kk-import', [KartuKeluargaController::class, 'import'])->name('kk.import');
        Route::get('kk-template', [KartuKeluargaController::class, 'downloadTemplate'])->name('kk.template');
        Route::post('kk/bulk-destroy', [KartuKeluargaController::class, 'bulkDestroy'])->name('kk.bulkDestroy');
    });
    Route::middleware(['permission:view_warga'])->group(function () {
        Route::get('kk', [KartuKeluargaController::class, 'index'])->name('kk.index');
        Route::get('kk/{kk}', [KartuKeluargaController::class, 'show'])->name('kk.show');
    });

    // Kelompok Rentan routes
    Route::middleware(['permission:manage_warga'])->group(function () {
        Route::get('kelompok-rentan/create', [\App\Http\Controllers\KelompokRentanController::class, 'create'])->name('kelompok-rentan.create');
        Route::post('kelompok-rentan', [\App\Http\Controllers\KelompokRentanController::class, 'store'])->name('kelompok-rentan.store');
        Route::get('kelompok-rentan/{kelompok_rentan}/edit', [\App\Http\Controllers\KelompokRentanController::class, 'edit'])->name('kelompok-rentan.edit');
        Route::put('kelompok-rentan/{kelompok_rentan}', [\App\Http\Controllers\KelompokRentanController::class, 'update'])->name('kelompok-rentan.update');
        Route::delete('kelompok-rentan/{kelompok_rentan}', [\App\Http\Controllers\KelompokRentanController::class, 'destroy'])->name('kelompok-rentan.destroy');
    });
    Route::middleware(['permission:view_warga'])->group(function () {
        Route::get('kelompok-rentan', [\App\Http\Controllers\KelompokRentanController::class, 'index'])->name('kelompok-rentan.index');
        Route::get('kelompok-rentan/{kelompok_rentan}', [\App\Http\Controllers\KelompokRentanController::class, 'show'])->name('kelompok-rentan.show');
    });

    // Sensus routes
    Route::middleware(['permission:manage_warga'])->group(function () {
        Route::get('sensus/create', [SensusController::class, 'create'])->name('sensus.create');
        Route::post('sensus', [SensusController::class, 'store'])->name('sensus.store');
        Route::get('sensus/{sensus}/edit', [SensusController::class, 'edit'])->name('sensus.edit');
        Route::put('sensus/{sensus}', [SensusController::class, 'update'])->name('sensus.update');
        Route::delete('sensus/{sensus}', [SensusController::class, 'destroy'])->name('sensus.destroy');
        Route::post('sensus/bulk-destroy', [SensusController::class, 'bulkDestroy'])->name('sensus.bulkDestroy');
    });
    Route::middleware(['permission:view_warga'])->group(function () {
        Route::get('sensus', [SensusController::class, 'index'])->name('sensus.index');
        Route::get('sensus/{sensus}', [SensusController::class, 'show'])->name('sensus.show');
    });

    // DPT routes (view only)
    Route::middleware(['permission:view_warga'])->group(function () {
        Route::get('/dpt', [DptController::class, 'index'])->name('dpt.index');
        Route::get('/dpt/export', [DptController::class, 'export'])->name('dpt.export');
        Route::get('/dpt/export-excel', [DptController::class, 'exportExcel'])->name('dpt.export.excel');
    });

    // Bantuan Sosial routes
    Route::middleware(['permission:manage_warga'])->group(function () {
        Route::get('bantuan/create', [BantuanController::class, 'create'])->name('bantuan.create');
        Route::post('bantuan', [BantuanController::class, 'store'])->name('bantuan.store');
        Route::get('bantuan/{bantuan}/edit', [BantuanController::class, 'edit'])->name('bantuan.edit');
        Route::put('bantuan/{bantuan}', [BantuanController::class, 'update'])->name('bantuan.update');
        Route::delete('bantuan/{bantuan}', [BantuanController::class, 'destroy'])->name('bantuan.destroy');
        Route::get('bantuan-export', [BantuanController::class, 'export'])->name('bantuan.export');
        Route::post('bantuan/bulk-destroy', [BantuanController::class, 'bulkDestroy'])->name('bantuan.bulkDestroy');
    });
    Route::middleware(['permission:view_warga'])->group(function () {
        Route::get('bantuan', [BantuanController::class, 'index'])->name('bantuan.index');
        Route::get('bantuan/{bantuan}', [BantuanController::class, 'show'])->name('bantuan.show');
    });

    // Master Jenis Bantuan routes
    Route::middleware(['permission:manage_warga'])->group(function () {
        Route::get('jenis-bantuan/create', [\App\Http\Controllers\JenisBantuanController::class, 'create'])->name('jenis-bantuan.create');
        Route::post('jenis-bantuan', [\App\Http\Controllers\JenisBantuanController::class, 'store'])->name('jenis-bantuan.store');
        Route::get('jenis-bantuan/{jenis_bantuan}/edit', [\App\Http\Controllers\JenisBantuanController::class, 'edit'])->name('jenis-bantuan.edit');
        Route::put('jenis-bantuan/{jenis_bantuan}', [\App\Http\Controllers\JenisBantuanController::class, 'update'])->name('jenis-bantuan.update');
        Route::delete('jenis-bantuan/{jenis_bantuan}', [\App\Http\Controllers\JenisBantuanController::class, 'destroy'])->name('jenis-bantuan.destroy');
    });
    Route::middleware(['permission:view_warga'])->group(function () {
        Route::get('jenis-bantuan', [\App\Http\Controllers\JenisBantuanController::class, 'index'])->name('jenis-bantuan.index');
    });

    // Jadwal Ronda routes
    Route::middleware(['permission:manage_ronda'])->group(function () {
        Route::get('ronda/create', [\App\Http\Controllers\JadwalRondaController::class, 'create'])->name('ronda.create');
        Route::post('ronda', [\App\Http\Controllers\JadwalRondaController::class, 'store'])->name('ronda.store');
        Route::get('ronda/{ronda}/edit', [\App\Http\Controllers\JadwalRondaController::class, 'edit'])->name('ronda.edit');
        Route::put('ronda/{ronda}', [\App\Http\Controllers\JadwalRondaController::class, 'update'])->name('ronda.update');
        Route::delete('ronda/{ronda}', [\App\Http\Controllers\JadwalRondaController::class, 'destroy'])->name('ronda.destroy');
        Route::post('ronda/{ronda}/kehadiran', [\App\Http\Controllers\KehadiranRondaController::class, 'store'])->name('ronda.kehadiran.store');
        Route::post('ronda/pindah/{kehadiran}/selesai', [\App\Http\Controllers\KehadiranRondaController::class, 'selesaikanPindah'])->name('ronda.pindah.selesai');
    });
    Route::middleware(['permission:view_ronda'])->group(function () {
        Route::get('ronda', [\App\Http\Controllers\JadwalRondaController::class, 'index'])->name('ronda.index');
        Route::get('ronda/pindah', [\App\Http\Controllers\KehadiranRondaController::class, 'daftarPindah'])->name('ronda.pindah.index');
        Route::get('ronda/{ronda}', [\App\Http\Controllers\JadwalRondaController::class, 'show'])->name('ronda.show');
        Route::get('ronda/{ronda}/print', [\App\Http\Controllers\JadwalRondaController::class, 'print'])->name('ronda.print');
        Route::get('ronda/{ronda}/kehadiran', [\App\Http\Controllers\KehadiranRondaController::class, 'index'])->name('ronda.kehadiran');
    });

    // Denda Ronda routes
    Route::middleware(['permission:manage_ronda'])->group(function () {
        Route::put('denda-ronda/{denda}', [\App\Http\Controllers\DendaRondaController::class, 'update'])->name('denda-ronda.update');
        Route::post('denda-ronda/bayar-massal', [\App\Http\Controllers\DendaRondaController::class, 'bayarMassal'])->name('denda-ronda.bayar-massal');
    });
    Route::middleware(['permission:view_ronda'])->group(function () {
        Route::get('denda-ronda', [\App\Http\Controllers\DendaRondaController::class, 'index'])->name('denda-ronda.index');
    });

    // =============================================
    // KEUANGAN - View and Manage permissions
    // =============================================
    // IMPORTANT: Create routes MUST be defined BEFORE show routes with {param}

    // Iuran routes
    Route::middleware(['permission:manage_keuangan'])->group(function () {
        Route::get('iuran/create', [IuranController::class, 'create'])->name('iuran.create');
        Route::post('iuran', [IuranController::class, 'store'])->name('iuran.store');
        Route::get('iuran/{iuran}/edit', [IuranController::class, 'edit'])->name('iuran.edit');
        Route::put('iuran/{iuran}', [IuranController::class, 'update'])->name('iuran.update');
        Route::delete('iuran/{iuran}', [IuranController::class, 'destroy'])->name('iuran.destroy');
        Route::get('iuran-export', [IuranController::class, 'export'])->name('iuran.export');
        Route::get('iuran-export-pdf', [IuranController::class, 'exportPdf'])->name('iuran.exportPdf');
        Route::get('iuran-rekap-mingguan', [IuranController::class, 'exportRekapMingguan'])->name('iuran.rekapMingguan');
        Route::post('iuran/bulk-destroy', [IuranController::class, 'bulkDestroy'])->name('iuran.bulkDestroy');
        Route::post('iuran/bulk-pay', [IuranController::class, 'bulkPay'])->name('iuran.bulkPay');
        Route::post('iuran/{iuran}/pay', [IuranController::class, 'pay'])->name('iuran.pay');
        Route::post('iuran/mass-generate', [IuranController::class, 'massGenerate'])->name('iuran.massGenerate');
        Route::post('iuran/{iuran}/toggle-status', [IuranController::class, 'quickToggle'])->name('iuran.quickToggle');
    });
    Route::middleware(['permission:view_keuangan'])->group(function () {
        Route::get('iuran', [IuranController::class, 'index'])->name('iuran.index');
        Route::get('iuran/{iuran}', [IuranController::class, 'show'])->name('iuran.show');
    });

    // Pengeluaran routes
    Route::middleware(['permission:manage_keuangan'])->group(function () {
        Route::get('pengeluaran/create', [PengeluaranController::class, 'create'])->name('pengeluaran.create');
        Route::post('pengeluaran', [PengeluaranController::class, 'store'])->name('pengeluaran.store');
        Route::get('pengeluaran/{pengeluaran}/edit', [PengeluaranController::class, 'edit'])->name('pengeluaran.edit');
        Route::put('pengeluaran/{pengeluaran}', [PengeluaranController::class, 'update'])->name('pengeluaran.update');
        Route::delete('pengeluaran/{pengeluaran}', [PengeluaranController::class, 'destroy'])->name('pengeluaran.destroy');
        Route::get('pengeluaran-export', [PengeluaranController::class, 'export'])->name('pengeluaran.export');
        Route::post('pengeluaran/bulk-destroy', [PengeluaranController::class, 'bulkDestroy'])->name('pengeluaran.bulkDestroy');
    });
    Route::middleware(['permission:view_keuangan'])->group(function () {
        Route::get('pengeluaran', [PengeluaranController::class, 'index'])->name('pengeluaran.index');
        Route::get('pengeluaran/{pengeluaran}', [PengeluaranController::class, 'show'])->name('pengeluaran.show');
    });

    // Kas routes (view only)
    Route::middleware(['permission:view_keuangan'])->group(function () {
        Route::get('/kas', [KasController::class, 'index'])->name('kas.index');
        Route::get('/kas/export', [KasController::class, 'export'])->name('kas.export');
        Route::get('/kas/export-pdf', [KasController::class, 'exportPdf'])->name('kas.exportPdf');
    });

    // Kas Kegiatan routes
    Route::middleware(['permission:manage_keuangan'])->group(function () {
        Route::get('kas-kegiatan/create', [KasKegiatanController::class, 'create'])->name('kas-kegiatan.create');
        Route::post('kas-kegiatan', [KasKegiatanController::class, 'store'])->name('kas-kegiatan.store');
        Route::get('kas-kegiatan/{kas_kegiatan}/edit', [KasKegiatanController::class, 'edit'])->name('kas-kegiatan.edit');
        Route::put('kas-kegiatan/{kas_kegiatan}', [KasKegiatanController::class, 'update'])->name('kas-kegiatan.update');
        Route::delete('kas-kegiatan/{kas_kegiatan}', [KasKegiatanController::class, 'destroy'])->name('kas-kegiatan.destroy');
        Route::post('kas-kegiatan/{kas_kegiatan}/transaksi', [KasKegiatanController::class, 'storeTransaksi'])->name('kas-kegiatan.transaksi.store');
        Route::delete('kas-kegiatan/{kas_kegiatan}/transaksi/{transaksi}', [KasKegiatanController::class, 'destroyTransaksi'])->name('kas-kegiatan.transaksi.destroy');
    });
    Route::middleware(['permission:view_keuangan'])->group(function () {
        Route::get('kas-kegiatan', [KasKegiatanController::class, 'index'])->name('kas-kegiatan.index');
        Route::get('kas-kegiatan/{kas_kegiatan}', [KasKegiatanController::class, 'show'])->name('kas-kegiatan.show');
    });

    // Master Jenis Iuran routes
    Route::middleware(['permission:manage_keuangan'])->group(function () {
        Route::get('jenis-iuran/create', [\App\Http\Controllers\JenisIuranController::class, 'create'])->name('jenis-iuran.create');
        Route::post('jenis-iuran', [\App\Http\Controllers\JenisIuranController::class, 'store'])->name('jenis-iuran.store');
        Route::get('jenis-iuran/{jenis_iuran}/edit', [\App\Http\Controllers\JenisIuranController::class, 'edit'])->name('jenis-iuran.edit');
        Route::put('jenis-iuran/{jenis_iuran}', [\App\Http\Controllers\JenisIuranController::class, 'update'])->name('jenis-iuran.update');
        Route::delete('jenis-iuran/{jenis_iuran}', [\App\Http\Controllers\JenisIuranController::class, 'destroy'])->name('jenis-iuran.destroy');
    });
    Route::middleware(['permission:view_keuangan'])->group(function () {
        Route::get('jenis-iuran', [\App\Http\Controllers\JenisIuranController::class, 'index'])->name('jenis-iuran.index');
    });

    // Laporan Keuangan routes (view only)
    Route::middleware(['permission:view_keuangan'])->group(function () {
        Route::get('laporan/keuangan', [\App\Http\Controllers\LaporanKeuanganController::class, 'index'])->name('laporan.keuangan.index');
        Route::get('laporan/keuangan/tunggakan', [\App\Http\Controllers\LaporanKeuanganController::class, 'tunggakan'])->name('laporan.keuangan.tunggakan');
        Route::get('laporan/keuangan/export-pdf', [\App\Http\Controllers\LaporanKeuanganController::class, 'exportPdf'])->name('laporan.keuangan.export-pdf');
        Route::get('laporan/keuangan/chart-data', [\App\Http\Controllers\LaporanKeuanganController::class, 'chartData'])->name('laporan.keuangan.chart-data');
    });

    // =============================================
    // SURAT - View and Manage permissions
    // =============================================
    // IMPORTANT: Create routes MUST be defined BEFORE show routes with {param}

    // Surat routes
    Route::middleware(['permission:manage_surat'])->group(function () {
        Route::get('surat/create', [SuratController::class, 'create'])->name('surat.create');
        Route::post('surat', [SuratController::class, 'store'])->name('surat.store');
        Route::get('surat/{surat}/edit', [SuratController::class, 'edit'])->name('surat.edit');
        Route::put('surat/{surat}', [SuratController::class, 'update'])->name('surat.update');
        Route::delete('surat/{surat}', [SuratController::class, 'destroy'])->name('surat.destroy');
        Route::post('surat/bulk-destroy', [SuratController::class, 'bulkDestroy'])->name('surat.bulkDestroy');
    });
    Route::middleware(['permission:view_surat'])->group(function () {
        Route::get('surat', [SuratController::class, 'index'])->name('surat.index');
        Route::get('surat/{surat}', [SuratController::class, 'show'])->name('surat.show');
        Route::get('surat/{surat}/print', [SuratController::class, 'print'])->name('surat.print');
    });

    // Template Berita Acara routes
    Route::middleware(['permission:manage_surat'])->group(function () {
        Route::get('template-berita-acara/create', [\App\Http\Controllers\TemplateBeritaAcaraController::class, 'create'])->name('template-berita-acara.create');
        Route::post('template-berita-acara', [\App\Http\Controllers\TemplateBeritaAcaraController::class, 'store'])->name('template-berita-acara.store');
        Route::get('template-berita-acara/{templateBeritaAcara}/edit', [\App\Http\Controllers\TemplateBeritaAcaraController::class, 'edit'])->name('template-berita-acara.edit');
        Route::put('template-berita-acara/{templateBeritaAcara}', [\App\Http\Controllers\TemplateBeritaAcaraController::class, 'update'])->name('template-berita-acara.update');
        Route::delete('template-berita-acara/{templateBeritaAcara}', [\App\Http\Controllers\TemplateBeritaAcaraController::class, 'destroy'])->name('template-berita-acara.destroy');
        Route::post('template-berita-acara/{templateBeritaAcara}/duplicate', [\App\Http\Controllers\TemplateBeritaAcaraController::class, 'duplicate'])->name('template-berita-acara.duplicate');
    });
    Route::middleware(['permission:view_surat'])->group(function () {
        Route::get('template-berita-acara', [\App\Http\Controllers\TemplateBeritaAcaraController::class, 'index'])->name('template-berita-acara.index');
        Route::get('template-berita-acara/{templateBeritaAcara}', [\App\Http\Controllers\TemplateBeritaAcaraController::class, 'show'])->name('template-berita-acara.show');
    });

    // Daftar Hadir routes
    Route::middleware(['permission:manage_surat'])->group(function () {
        Route::post('daftar-hadir/generate', [\App\Http\Controllers\DaftarHadirController::class, 'generate'])->name('daftar-hadir.generate');
    });
    Route::middleware(['permission:view_surat'])->group(function () {
        Route::get('daftar-hadir', [\App\Http\Controllers\DaftarHadirController::class, 'index'])->name('daftar-hadir.index');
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
