<?php

use App\Http\Controllers\Api\AdminMotorController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\PublicMotorController;
use App\Http\Controllers\Api\SalesTransactionController;
use App\Http\Controllers\Api\ShowroomSettingController;
use Illuminate\Support\Facades\Route;

// Public Routes (Katalog & Informasi Showroom untuk Pelanggan & Umum)
Route::get('/motor', [PublicMotorController::class, 'index'])->name('api.motor.index');
Route::get('/motor/meta/filters', [PublicMotorController::class, 'filterMeta'])->name('api.motor.filters');
Route::get('/motor/{id}', [PublicMotorController::class, 'show'])->name('api.motor.show');
Route::get('/kontak', [PublicMotorController::class, 'kontak'])->name('api.kontak');

// Auth Routes (Rate limited to prevent brute-force attempts — FR-25)
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login');

// Protected Admin Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me'])->name('api.me');
    Route::put('/me', [AuthController::class, 'updateProfile'])->name('api.me.update');
    Route::put('/me/password', [AuthController::class, 'updatePassword'])->name('api.me.password');
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');

    // Dashboard Statistics
    Route::get('admin/dashboard', [DashboardController::class, 'index'])->name('api.admin.dashboard');

    // Showroom Settings
    Route::get('admin/pengaturan', [ShowroomSettingController::class, 'show'])->name('api.admin.pengaturan.show');
    Route::put('admin/pengaturan', [ShowroomSettingController::class, 'update'])->name('api.admin.pengaturan.update');

    // Admin Motor CRUD
    Route::apiResource('admin/motor', AdminMotorController::class)->names('api.admin.motor');
    Route::post('admin/motor/{id}', [AdminMotorController::class, 'update'])->name('api.admin.motor.post_update');

    // Sales Transactions Exports (Defined before {id})
    Route::get('admin/transaksi/export/excel', [SalesTransactionController::class, 'exportExcel'])->name('api.admin.transaksi.export_excel');
    Route::get('admin/transaksi/export/csv', [SalesTransactionController::class, 'exportCsv'])->name('api.admin.transaksi.export_csv');

    // Sales Transactions CRUD & Recap
    Route::get('admin/transaksi/rekap', [SalesTransactionController::class, 'rekap'])->name('api.admin.transaksi.rekap');
    Route::get('admin/transaksi', [SalesTransactionController::class, 'index'])->name('api.admin.transaksi.index');
    Route::post('admin/transaksi', [SalesTransactionController::class, 'store'])->name('api.admin.transaksi.store');
    Route::get('admin/transaksi/{id}', [SalesTransactionController::class, 'show'])->name('api.admin.transaksi.show');
});
