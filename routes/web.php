<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Klien\KlienPortalController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Pegawai\PegawaiPortalController;
use App\Http\Controllers\SuperAdmin\SuperAdminController;
use App\Http\Controllers\Wo\AcaraController;
use App\Http\Controllers\Wo\AnggaranController;
use App\Http\Controllers\Wo\AuditController;
use App\Http\Controllers\Wo\DashboardController as WoDashboardController;
use App\Http\Controllers\Wo\KlienController;
use App\Http\Controllers\Wo\LaporanController;
use App\Http\Controllers\Wo\PaketController;
use App\Http\Controllers\Wo\PegawaiController;
use App\Http\Controllers\Wo\PembayaranController;
use App\Http\Controllers\Wo\PemesananController;
use App\Http\Controllers\Wo\VendorController;
use Illuminate\Support\Facades\Route;

// Public Landing & Direktori WO Bandar Lampung
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/direktori-wo/{slug}', [LandingController::class, 'showWo'])->name('public.wo.show');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegisterKlien'])->name('register');
    Route::post('/register', [AuthController::class, 'registerKlien'])->name('register.submit');

    Route::get('/register-wo', [AuthController::class, 'showRegisterWo'])->name('register.wo');
    Route::post('/register-wo', [AuthController::class, 'registerWo'])->name('register.wo.submit');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Redirect /dashboard ke dashboard sesuai role
Route::get('/dashboard', function () {
    return redirect()->route(auth()->user()->dashboardRouteName());
})->middleware('auth')->name('dashboard');

// 1. SUPER ADMIN ROUTES
Route::prefix('superadmin')
    ->name('superadmin.')
    ->middleware(['auth', 'role:super_admin'])
    ->group(function () {
        Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/tenants', [SuperAdminController::class, 'tenants'])->name('tenants.index');
        Route::get('/tenants/{tenant}', [SuperAdminController::class, 'showTenant'])->name('tenants.show');
        Route::post('/tenants/{tenant}/verify', [SuperAdminController::class, 'verifyTenant'])->name('tenants.verify');
        Route::post('/tenants/{tenant}/toggle-active', [SuperAdminController::class, 'toggleTenantActive'])->name('tenants.toggle');
        Route::get('/users', [SuperAdminController::class, 'users'])->name('users.index');
        Route::post('/users/{user}/toggle-active', [SuperAdminController::class, 'toggleUserActive'])->name('users.toggle');
        Route::get('/audit-logs', [SuperAdminController::class, 'auditLogs'])->name('audit.index');
    });

// 2. ADMIN WO ROUTES (Multi-Tenant Isolated)
Route::prefix('wo')
    ->name('wo.')
    ->middleware(['auth', 'role:admin_wo', 'tenant.active'])
    ->group(function () {
        Route::get('/dashboard', [WoDashboardController::class, 'index'])->name('dashboard');
        Route::get('/profil', [WoDashboardController::class, 'editProfile'])->name('profile.edit');
        Route::put('/profil', [WoDashboardController::class, 'updateProfile'])->name('profile.update');

        // Pegawai
        Route::get('/pegawai', [PegawaiController::class, 'index'])->name('pegawai.index');
        Route::post('/pegawai', [PegawaiController::class, 'store'])->name('pegawai.store');
        Route::put('/pegawai/{pegawai}', [PegawaiController::class, 'update'])->name('pegawai.update');
        Route::delete('/pegawai/{pegawai}', [PegawaiController::class, 'destroy'])->name('pegawai.destroy');

        // Klien
        Route::get('/klien', [KlienController::class, 'index'])->name('klien.index');
        Route::post('/klien', [KlienController::class, 'store'])->name('klien.store');
        Route::get('/klien/{klien}', [KlienController::class, 'show'])->name('klien.show');
        Route::put('/klien/{klien}', [KlienController::class, 'update'])->name('klien.update');
        Route::delete('/klien/{klien}', [KlienController::class, 'destroy'])->name('klien.destroy');

        // Paket & Kategori Paket
        Route::get('/paket', [PaketController::class, 'index'])->name('paket.index');
        Route::post('/paket', [PaketController::class, 'store'])->name('paket.store');
        Route::put('/paket/{paket}', [PaketController::class, 'update'])->name('paket.update');
        Route::delete('/paket/{paket}', [PaketController::class, 'destroy'])->name('paket.destroy');
        Route::post('/kategori-paket', [PaketController::class, 'storeKategori'])->name('paket.kategori.store');
        Route::delete('/kategori-paket/{kategori}', [PaketController::class, 'destroyKategori'])->name('paket.kategori.destroy');

        // Vendor & Kategori Vendor
        Route::get('/vendor', [VendorController::class, 'index'])->name('vendor.index');
        Route::post('/vendor', [VendorController::class, 'store'])->name('vendor.store');
        Route::put('/vendor/{vendor}', [VendorController::class, 'update'])->name('vendor.update');
        Route::delete('/vendor/{vendor}', [VendorController::class, 'destroy'])->name('vendor.destroy');
        Route::post('/kategori-vendor', [VendorController::class, 'storeKategori'])->name('vendor.kategori.store');
        Route::delete('/kategori-vendor/{kategori}', [VendorController::class, 'destroyKategori'])->name('vendor.kategori.destroy');

        // Pemesanan
        Route::get('/pemesanan', [PemesananController::class, 'index'])->name('pemesanan.index');
        Route::post('/pemesanan', [PemesananController::class, 'store'])->name('pemesanan.store');
        Route::get('/pemesanan/{pemesanan}', [PemesananController::class, 'show'])->name('pemesanan.show');
        Route::post('/pemesanan/{pemesanan}/status', [PemesananController::class, 'updateStatus'])->name('pemesanan.status');
        Route::post('/pemesanan/{pemesanan}/items', [PemesananController::class, 'addItem'])->name('pemesanan.items.store');
        Route::post('/pemesanan/{pemesanan}/dokumen', [PemesananController::class, 'uploadDokumen'])->name('pemesanan.dokumen.store');

        // Acara, Rundown & Tugas
        Route::get('/acara', [AcaraController::class, 'index'])->name('acara.index');
        Route::post('/acara', [AcaraController::class, 'store'])->name('acara.store');
        Route::get('/acara/{acara}', [AcaraController::class, 'show'])->name('acara.show');
        Route::put('/acara/{acara}', [AcaraController::class, 'update'])->name('acara.update');
        Route::post('/acara/{acara}/rundown', [AcaraController::class, 'storeRundown'])->name('acara.rundown.store');
        Route::patch('/acara/{acara}/rundown/{rundown}', [AcaraController::class, 'updateRundown'])->name('acara.rundown.update');
        Route::delete('/acara/{acara}/rundown/{rundown}', [AcaraController::class, 'destroyRundown'])->name('acara.rundown.destroy');
        Route::post('/acara/{acara}/tugas', [AcaraController::class, 'storeTugas'])->name('acara.tugas.store');
        Route::delete('/acara/{acara}/tugas/{tugas}', [AcaraController::class, 'destroyTugas'])->name('acara.tugas.destroy');

        // Pembayaran
        Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
        Route::post('/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
        Route::post('/pembayaran/{pembayaran}/verify', [PembayaranController::class, 'verify'])->name('pembayaran.verify');

        // Anggaran & Pengeluaran
        Route::get('/anggaran', [AnggaranController::class, 'index'])->name('anggaran.index');
        Route::post('/anggaran', [AnggaranController::class, 'storeAnggaran'])->name('anggaran.store');
        Route::post('/kategori-pengeluaran', [AnggaranController::class, 'storeKategori'])->name('anggaran.kategori.store');
        Route::post('/pengeluaran', [AnggaranController::class, 'storePengeluaran'])->name('anggaran.pengeluaran.store');
        Route::delete('/pengeluaran/{pengeluaran}', [AnggaranController::class, 'destroyPengeluaran'])->name('anggaran.pengeluaran.destroy');

        // Laporan & PDF
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');

        // Audit Log Tenant
        Route::get('/audit', [AuditController::class, 'index'])->name('audit.index');
    });

// 3. PEGAWAI WO ROUTES (Multi-Tenant Isolated)
Route::prefix('pegawai')
    ->name('pegawai.')
    ->middleware(['auth', 'role:pegawai', 'tenant.active'])
    ->group(function () {
        Route::get('/dashboard', [PegawaiPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/acara', [PegawaiPortalController::class, 'acaraIndex'])->name('acara.index');
        Route::get('/acara/{acara}', [PegawaiPortalController::class, 'acaraShow'])->name('acara.show');
        Route::get('/tugas', [PegawaiPortalController::class, 'tugasIndex'])->name('tugas.index');
        Route::patch('/tugas/{tugas}', [PegawaiPortalController::class, 'updateTugas'])->name('tugas.update');
        Route::patch('/rundown/{rundown}', [PegawaiPortalController::class, 'updateRundown'])->name('rundown.update');
    });

// 4. KLIEN ROUTES
Route::prefix('klien')
    ->name('klien.')
    ->middleware(['auth', 'role:klien'])
    ->group(function () {
        Route::get('/dashboard', [KlienPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/wo', [KlienPortalController::class, 'katalogWo'])->name('wo.index');
        Route::get('/wo/{slug}', [KlienPortalController::class, 'showWo'])->name('wo.show');
        Route::get('/paket/{paket}', [KlienPortalController::class, 'showPaket'])->name('paket.show');
        Route::post('/paket/{paket}/pesan', [KlienPortalController::class, 'storePemesanan'])->name('paket.pesan');
        Route::get('/pemesanan', [KlienPortalController::class, 'pemesananIndex'])->name('pemesanan.index');
        Route::get('/pemesanan/{id}', [KlienPortalController::class, 'showPemesanan'])->name('pemesanan.show');
        Route::post('/pemesanan/{id}/pembayaran', [KlienPortalController::class, 'uploadPembayaran'])->name('pemesanan.pembayaran');
        Route::get('/pemesanan/{id}/invoice', [KlienPortalController::class, 'downloadInvoice'])->name('pemesanan.invoice');
    });
