<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DisbursementController;
use App\Http\Controllers\MuzakiController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\LspdController;
use Illuminate\Support\Facades\Route;

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Protected routes (semua halaman wajib login)
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Penerimaan dana: kelola hanya penghimpun, verifikasi hanya keuangan, lihat semua role
    // Catatan: route statis (create) didaftarkan sebelum {transaction} agar tidak bentrok.
    Route::middleware('role:penghimpun')->group(function () {
        Route::resource('transactions', TransactionController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
    });
    Route::middleware('role:keuangan')->group(function () {
        Route::post('transactions/{transaction}/verify', [TransactionController::class, 'verify'])->name('transactions.verify');
        Route::post('transactions/{transaction}/reject', [TransactionController::class, 'reject'])->name('transactions.reject');
    });
    Route::middleware('role:ketua|penghimpun|penyalur|keuangan')->group(function () {
        Route::resource('transactions', TransactionController::class)->only(['index', 'show']);
    });

    // Muzaki/Donatur: kelola hanya penghimpun, lihat semua role
    Route::middleware('role:penghimpun')->group(function () {
        Route::resource('muzakis', MuzakiController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
    });
    Route::middleware('role:ketua|penghimpun|penyalur|keuangan')->group(function () {
        Route::resource('muzakis', MuzakiController::class)->only(['index', 'show']);
    });

    // Program: semua role boleh melihat & mengajukan; ketua mengelola & approve/reject
    Route::resource('programs', ProgramController::class)->only(['index', 'create', 'store', 'show']);
    Route::middleware('role:ketua')->group(function () {
        Route::resource('programs', ProgramController::class)->only(['edit', 'update', 'destroy']);
        Route::post('programs/{program}/approve', [ProgramController::class, 'approve'])->name('programs.approve');
        Route::post('programs/{program}/reject', [ProgramController::class, 'reject'])->name('programs.reject');
    });

    // Penyaluran: kelola hanya penyalur, lihat ketua/penyalur/penghimpun
    Route::middleware('role:penyalur')->group(function () {
        Route::resource('disbursements', DisbursementController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
    });
    Route::middleware('role:ketua|penyalur|penghimpun')->group(function () {
        Route::get('disbursements-export', [DisbursementController::class, 'export'])->name('disbursements.export');
        Route::resource('disbursements', DisbursementController::class)->only(['index', 'show']);
    });

    // Laporan: ketua, penghimpun, keuangan
    Route::middleware('role:ketua|penghimpun|keuangan')->group(function () {
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/lspd', [LspdController::class, 'index'])->name('reports.lspd');
        Route::get('reports/rekap', [ReportController::class, 'rekap'])->name('reports.rekap');
    });
});
