<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// ROUTE REDIRECT SETELAH LOGIN BERDASARKAN ROLE
Route::get('/dashboard', function () {
    $user = Auth::user();
    
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    
    return redirect()->route('kasir.index');
})->middleware(['auth'])->name('dashboard');

Route::get('/profile', function () {
    return redirect()->route('dashboard');
})->middleware(['auth'])->name('profile.edit');

// GRUP BERSAMA (Admin & Kasir)
Route::middleware(['auth'])->group(function () {
    Route::get('/riwayat', [KasirController::class, 'riwayat'])->name('kasir.riwayat');
    Route::get('/transaksi/{id}', [KasirController::class, 'show'])->name('kasir.show')->whereNumber('id');
});

// Di dalam GRUP ADMIN:
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    
    // Export Data Barang (XLSX & PDF)
    Route::get('/barang/export/excel', [BarangController::class, 'exportExcel'])->name('barang.exportExcel');
    Route::get('/barang/export/pdf', [BarangController::class, 'exportPdf'])->name('barang.exportPdf');
    Route::resource('barang', BarangController::class)->except('show');

    Route::resource('users', UserController::class)->except('show');

    // Export Riwayat Transaksi (CSV, XLSX, & PDF)
    Route::get('/riwayat/export', [KasirController::class, 'exportCsv'])->name('kasir.exportCsv');
    Route::get('/riwayat/export/excel', [KasirController::class, 'exportExcel'])->name('kasir.exportExcel');
    Route::get('/riwayat/export/pdf', [KasirController::class, 'exportPdf'])->name('kasir.exportPdf');
    Route::delete('/transaksi/{id}', [KasirController::class, 'destroy'])->name('kasir.destroy')->whereNumber('id');
});

// Di dalam GRUP KASIR:
Route::middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
    Route::post('/cart/{id}', [KasirController::class, 'addCart'])->name('kasir.addCart')->whereNumber('id');
    Route::patch('/cart/{id}', [KasirController::class, 'updateCart'])->name('kasir.updateCart')->whereNumber('id');
    Route::delete('/cart/{id}', [KasirController::class, 'removeCart'])->name('kasir.removeCart')->whereNumber('id');
    Route::post('/checkout', [KasirController::class, 'checkout'])->name('kasir.checkout');
});

require __DIR__.'/auth.php';