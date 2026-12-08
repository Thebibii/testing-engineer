<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ChartOfAccountController;
use App\Http\Controllers\CoaCategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Aplikasi akuntansi
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Master kategori COA
    Route::get('/kategori-coa', [CoaCategoryController::class, 'index'])->name('categories.index');
    Route::get('/kategori-coa/tambah', [CoaCategoryController::class, 'create'])->name('categories.create');
    Route::post('/kategori-coa', [CoaCategoryController::class, 'store'])->name('categories.store');
    Route::get('/kategori-coa/{category}/ubah', [CoaCategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/kategori-coa/{category}', [CoaCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/kategori-coa/{category}', [CoaCategoryController::class, 'destroy'])->name('categories.destroy');

    // Master chart of account
    Route::get('/chart-of-account', [ChartOfAccountController::class, 'index'])->name('coas.index');
    Route::get('/chart-of-account/tambah', [ChartOfAccountController::class, 'create'])->name('coas.create');
    Route::post('/chart-of-account', [ChartOfAccountController::class, 'store'])->name('coas.store');
    Route::get('/chart-of-account/{coa}/ubah', [ChartOfAccountController::class, 'edit'])->name('coas.edit');
    Route::put('/chart-of-account/{coa}', [ChartOfAccountController::class, 'update'])->name('coas.update');
    Route::delete('/chart-of-account/{coa}', [ChartOfAccountController::class, 'destroy'])->name('coas.destroy');

    // Transaksi
    Route::get('/transaksi', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transaksi/tambah', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transaksi', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transaksi/{transaction}/ubah', [TransactionController::class, 'edit'])->name('transactions.edit');
    Route::put('/transaksi/{transaction}', [TransactionController::class, 'update'])->name('transactions.update');
    Route::delete('/transaksi/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');

    // Laporan
    Route::get('/laporan', [ReportController::class, 'index'])->name('report.index');
    Route::get('/laporan/export', [ReportController::class, 'export'])->name('report.export');
});
