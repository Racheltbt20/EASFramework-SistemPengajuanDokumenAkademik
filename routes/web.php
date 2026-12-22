<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JenisSuratController;
use App\Http\Controllers\PengajuanSuratController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'nocache'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Data mahasiswa — kelola master data
    Route::middleware('role:admin')->group(function () {
        Route::get('/students', [StudentController::class, 'index'])->name('students.index');
        Route::resource('students', StudentController::class)->except(['index', 'show', 'create', 'edit']);

        Route::get('/jenis-surat', [JenisSuratController::class, 'index'])->name('jenis-surat.index');
        Route::post('/jenis-surat', [JenisSuratController::class, 'store'])->name('jenis-surat.store');
        Route::put('/jenis-surat/{jenisSurat}', [JenisSuratController::class, 'update'])->name('jenis-surat.update');
        Route::delete('/jenis-surat/{jenisSurat}', [JenisSuratController::class, 'destroy'])->name('jenis-surat.destroy');

        Route::get('/pengajuan-surat', [PengajuanSuratController::class, 'index'])->name('pengajuan-surat.index');
        Route::patch('/pengajuan-surat/{pengajuan}/status', [PengajuanSuratController::class, 'updateStatus'])->name('pengajuan-surat.update-status');
        Route::get('/pengajuan-surat/export', [PengajuanSuratController::class, 'exportXlsx'])->name('pengajuan-surat.export');
    });

    // Pengajuan surat — index bisa diakses admin & mahasiswa
    Route::get('/pengajuan-surat/{pengajuan}/download', [PengajuanSuratController::class, 'downloadSurat'])->name('pengajuan-surat.download');    

    // Role Mahasiswa
    Route::middleware('role:mahasiswa')->group(function () {
        Route::get('/ajukan-surat', [PengajuanSuratController::class, 'create'])->name('pengajuan-surat.create');
        Route::post('/pengajuan-surat', [PengajuanSuratController::class, 'store'])->name('pengajuan-surat.store');
        Route::get('/riwayat-pengajuan', [PengajuanSuratController::class, 'riwayat'])->name('pengajuan-surat.riwayat');
    });
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('guest')->group(function () {
    Route::view('/', 'beranda')->name('beranda');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

// Route::get('/test-error', function () {
//     throw new \Exception('Tes error 500');
// });