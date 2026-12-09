<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SeafoodController;
use App\Http\Controllers\AuthController;

// Halaman Publik (Pembeli)
Route::get('/', [SeafoodController::class, 'catalog'])->name('catalog');

// Autentikasi Admin
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Admin (Wajib Login)
Route::middleware('auth')->group(function () {
    // 1. Admin Kasir & Keuangan
    Route::get('/admin', [SeafoodController::class, 'dashboard'])->name('dashboard');
    Route::get('/admin/export', [SeafoodController::class, 'exportReport'])->name('report.export');

    Route::post('/admin/product/update-stock', [SeafoodController::class, 'updateStock'])->name('product.updateStock');
    Route::delete('/admin/product/{id}', [SeafoodController::class, 'destroyProduct'])->name('product.destroy');

    Route::post('/admin/sale', [SeafoodController::class, 'storeSale'])->name('sale.store');
    Route::post('/admin/expense', [SeafoodController::class, 'storeExpense'])->name('expense.store');
    Route::delete('/admin/sale/{id}', [SeafoodController::class, 'destroySale'])->name('sale.destroy');
    Route::delete('/admin/expense/{id}', [SeafoodController::class, 'destroyExpense'])->name('expense.destroy');

    // 2. Admin Pengiriman (Halaman Terpisah)
    Route::get('/admin/pengiriman', [SeafoodController::class, 'deliveriesPage'])->name('deliveries.index');
    Route::post('/admin/delivery', [SeafoodController::class, 'storeDelivery'])->name('delivery.store');
    Route::patch('/admin/delivery/{id}/status', [SeafoodController::class, 'updateDeliveryStatus'])->name('delivery.status');
    Route::post('/admin/delivery/{id}/proof', [SeafoodController::class, 'uploadDeliveryProof'])->name('delivery.proof');
    Route::delete('/admin/delivery/{id}', [SeafoodController::class, 'destroyDelivery'])->name('delivery.destroy');
});