<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SeafoodController;

// ==========================================
// 1. HALAMAN PUBLIK (KATALOG PEMBELI)
// ==========================================
Route::get('/', [SeafoodController::class, 'catalog'])->name('catalog');

// ==========================================
// 2. AUTENTIKASI (LOGIN & REGISTER)
// ==========================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// 3. HALAMAN INTERNAL (WAJIB LOGIN)
// ==========================================
Route::middleware('auth')->group(function () {

    // Dashboard Kasir & Keuangan (/admin)
    Route::get('/admin', [SeafoodController::class, 'dashboard'])->name('dashboard');
    Route::get('/admin/export-report', [SeafoodController::class, 'exportReport'])->name('report.export');

    // Manajemen Stok & Produk
    Route::post('/admin/product', [SeafoodController::class, 'storeProduct'])->name('product.store');
    Route::post('/admin/stock/update', [SeafoodController::class, 'updateStock'])->name('product.updateStock');
    Route::delete('/admin/product/{id}', [SeafoodController::class, 'destroyProduct'])->name('product.destroy');

    // Transaksi Penjualan & Pengeluaran
    Route::post('/admin/sale', [SeafoodController::class, 'storeSale'])->name('sale.store');
    Route::delete('/admin/sale/{id}', [SeafoodController::class, 'destroySale'])->name('sale.destroy');

    Route::post('/admin/expense', [SeafoodController::class, 'storeExpense'])->name('expense.store');
    Route::delete('/admin/expense/{id}', [SeafoodController::class, 'destroyExpense'])->name('expense.destroy');

    // Dashboard & Manajemen Pengiriman (/admin/pengiriman)
    Route::get('/admin/pengiriman', [SeafoodController::class, 'deliveriesPage'])->name('deliveries.index');
    Route::post('/admin/delivery', [SeafoodController::class, 'storeDelivery'])->name('delivery.store');
    Route::patch('/admin/delivery/{id}/status', [SeafoodController::class, 'updateDeliveryStatus'])->name('delivery.status');
    Route::post('/admin/delivery/{id}/proof', [SeafoodController::class, 'uploadDeliveryProof'])->name('delivery.proof');
    Route::delete('/admin/delivery/{id}', [SeafoodController::class, 'destroyDelivery'])->name('delivery.destroy');
});