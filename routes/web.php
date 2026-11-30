<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\BarangManagementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KlaimVerificationController;
use App\Http\Controllers\Admin\LaporanManagementController;
use App\Http\Controllers\Admin\LaporanVerificationController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KlaimController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\StudentDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:student'])->prefix('siswa')->group(function () {
    Route::get('/dashboard', StudentDashboardController::class)->name('dashboard.siswa');
    Route::get('/barang', [BarangController::class, 'index'])->name('siswa.barang.index');
    Route::get('/barang/hilang', [BarangController::class, 'hilang'])->name('siswa.barang.hilang');
    Route::get('/barang/ditemukan', [BarangController::class, 'ditemukan'])->name('siswa.barang.ditemukan');
    Route::get('/laporan/{laporan}', [BarangController::class, 'show'])->name('siswa.barang.show');
    Route::get('/laporan-saya', [LaporanController::class, 'index'])->name('siswa.laporan.index');
    Route::get('/laporan-baru', [LaporanController::class, 'create'])->name('siswa.laporan.create');
    Route::post('/laporan-baru', [LaporanController::class, 'store'])->name('siswa.laporan.store');
    Route::post('/laporan/{laporan}/selesaikan', [LaporanController::class, 'complete'])->name('siswa.laporan.complete');
    Route::post('/laporan/{laporan}/klaim', [KlaimController::class, 'store'])->name('siswa.klaim.store');
    Route::get('/klaim-saya', [KlaimController::class, 'index'])->name('siswa.klaim.index');
    Route::post('/klaim/{klaim}/konfirmasi-penyerahan', [KlaimController::class, 'confirmHandover'])->name('siswa.klaim.handover');
    Route::post('/notifikasi/{notification}/read', [KlaimController::class, 'markNotificationRead'])->name('siswa.notifications.read');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard.admin');

    Route::get('/barang', [BarangManagementController::class, 'index'])->name('admin.barang.index');
    Route::get('/barang/{barang}', [BarangManagementController::class, 'show'])->name('admin.barang.show');
    Route::get('/barang/{barang}/edit', [BarangManagementController::class, 'edit'])->name('admin.barang.edit');
    Route::put('/barang/{barang}', [BarangManagementController::class, 'update'])->name('admin.barang.update');
    Route::delete('/barang/{barang}', [BarangManagementController::class, 'destroy'])->name('admin.barang.destroy');

    Route::get('/laporan', [LaporanManagementController::class, 'index'])->name('admin.laporan.index');
    Route::get('/laporan/menunggu', [LaporanVerificationController::class, 'index'])->name('admin.laporan.pending');
    Route::get('/laporan/{laporan}', [LaporanManagementController::class, 'show'])->name('admin.laporan.show');
    Route::post('/laporan/{laporan}/verifikasi', [LaporanVerificationController::class, 'update'])->name('admin.laporan.verifikasi');

    Route::get('/klaim', [KlaimVerificationController::class, 'all'])->name('admin.klaim.index');
    Route::get('/klaim/menunggu', [KlaimVerificationController::class, 'index'])->name('admin.klaim.pending');
    Route::get('/klaim/{klaim}', [KlaimVerificationController::class, 'show'])->name('admin.klaim.show');
    Route::post('/klaim/{klaim}/verifikasi', [KlaimVerificationController::class, 'update'])->name('admin.klaim.verifikasi');

    Route::get('/aktivitas', [ActivityLogController::class, 'index'])->name('admin.activity.index');
});