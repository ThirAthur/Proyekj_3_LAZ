<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DisbursementController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\MuzakiController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// Auth
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Penerimaan dana (hanya penghimpun & ketua)
    Route::resource('transactions', TransactionController::class);

    // Muzaki/Donatur
    Route::resource('muzakis', MuzakiController::class);

    // Program
    Route::resource('programs', ProgramController::class);
    Route::post('programs/{program}/approve', [ProgramController::class, 'approve'])->name('programs.approve');
    Route::post('programs/{program}/reject',  [ProgramController::class, 'reject'])->name('programs.reject');

    // Penyaluran (hanya penyalur & ketua)
    Route::resource('disbursements', DisbursementController::class);

    // Laporan
    Route::get('reports',       [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/lspd',  [ReportController::class, 'lspd'])->name('reports.lspd');
    Route::get('reports/rekap', [ReportController::class, 'rekap'])->name('reports.rekap');
});
