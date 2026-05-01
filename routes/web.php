<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\TeknisiController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\KontrakController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Auth
Route::get('/admin/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/admin/setup',  [AuthController::class, 'showSetup'])->name('setup');
Route::post('/admin/setup', [AuthController::class, 'setup'])->name('setup.post');

// Admin Panel
Route::prefix('admin')->middleware('admin.auth')->group(function () {

    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Data Master
    Route::resource('layanan',  LayananController::class)->except(['create', 'edit', 'show']);
    Route::resource('produk',   ProdukController::class)->except(['create', 'edit', 'show']);
    Route::resource('customer', CustomerController::class)->except(['create', 'edit']);
    Route::resource('teknisi',  TeknisiController::class)->except(['create', 'edit', 'show']);

    // Transaksi
    Route::resource('transaksi', TransaksiController::class)->only(['index', 'create', 'store', 'show']);
    Route::patch('transaksi/{transaksi}/status', [TransaksiController::class, 'updateStatus'])->name('transaksi.updateStatus');
    Route::get('transaksi/{transaksi}/nota',     [TransaksiController::class, 'nota'])->name('transaksi.nota');

    // Jadwal
    Route::get('jadwal',                      [JadwalController::class, 'index'])->name('jadwal.index');
    Route::post('jadwal',                     [JadwalController::class, 'store'])->name('jadwal.store');
    Route::patch('jadwal/{jadwal}/status',    [JadwalController::class, 'updateStatus'])->name('jadwal.updateStatus');
    Route::delete('jadwal/{jadwal}',          [JadwalController::class, 'destroy'])->name('jadwal.destroy');

    // Maintenance Reminder
    Route::get('maintenance',                              [MaintenanceController::class, 'index'])->name('maintenance.index');
    Route::patch('maintenance/{reminder}/done',            [MaintenanceController::class, 'markDone'])->name('maintenance.done');
    Route::patch('maintenance/{reminder}/notified',        [MaintenanceController::class, 'markNotified'])->name('maintenance.notified');

    // Kontrak Maintenance
    Route::get('kontrak',                              [KontrakController::class, 'index'])->name('kontrak.index');
    Route::post('kontrak',                             [KontrakController::class, 'store'])->name('kontrak.store');
    Route::post('kontrak/{kontrak}/perpanjang',        [KontrakController::class, 'perpanjang'])->name('kontrak.perpanjang');
    Route::delete('kontrak/{kontrak}',                 [KontrakController::class, 'destroy'])->name('kontrak.destroy');

    // Laporan
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');

    // Setting (Owner Only)
    Route::middleware('owner.only')->group(function () {
        Route::get('setting',                    [SettingController::class, 'index'])->name('setting.index');
        Route::post('setting/profil',            [SettingController::class, 'updateProfil'])->name('setting.profil');
        Route::post('setting/password',          [SettingController::class, 'updatePassword'])->name('setting.password');
        Route::post('setting/sistem',            [SettingController::class, 'updateSistem'])->name('setting.sistem');
        Route::post('setting/admin',             [SettingController::class, 'addAdmin'])->name('setting.admin.add');
        Route::delete('setting/admin/{admin}',   [SettingController::class, 'deleteAdmin'])->name('setting.admin.delete');
        Route::get('admin-users',                [AuthController::class, 'manageUsers'])->name('admin.users');
        Route::post('admin-users',               [AuthController::class, 'storeUser'])->name('admin.users.store');
        Route::delete('admin-users/{admin}',     [AuthController::class, 'deleteUser'])->name('admin.users.delete');
    });

    Route::get('change-password',  [AuthController::class, 'showChangePassword'])->name('change.password');
    Route::post('change-password', [AuthController::class, 'changePassword'])->name('change.password.post');
});