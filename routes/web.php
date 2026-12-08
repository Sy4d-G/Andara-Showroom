<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminMotorController;
use App\Http\Controllers\Admin\ShowroomSettingController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Kasir\KasirDashboardController;
use App\Http\Controllers\Kasir\KasirMotorController;
use App\Http\Controllers\Kasir\KasirTransactionController;
use App\Http\Controllers\Owner\OwnerDashboardController;
use App\Http\Controllers\Owner\OwnerMotorController;
use App\Http\Controllers\Owner\OwnerReportController;
use App\Http\Controllers\Owner\OwnerTransactionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicCatalogController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;

// Storefront Publik (tanpa login)
Route::get('/', [PublicCatalogController::class, 'home'])->name('home');
Route::get('/motor', [PublicCatalogController::class, 'index'])->name('catalog.index');
Route::get('/motor/{motor}', [PublicCatalogController::class, 'show'])->whereNumber('motor')->name('catalog.show');
Route::get('/tentang', [PublicCatalogController::class, 'about'])->name('about');
Route::get('/kontak', [PublicCatalogController::class, 'contact'])->name('contact');

// Autentikasi Sesi Web
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');
});

Route::middleware(['auth', 'active'])->group(function (): void {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// Panel Administrator (W3 Kelola Pengguna, Master Unit Motor, Pengaturan Showroom)
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'active', 'role:admin'])
    ->group(function (): void {
        Route::get('/', fn (): RedirectResponse => redirect()->route('admin.dashboard'))->name('index');
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/pengguna', [UserManagementController::class, 'index'])->name('users.index');
        Route::get('/pengguna/create', [UserManagementController::class, 'create'])->name('users.create');
        Route::post('/pengguna', [UserManagementController::class, 'store'])->name('users.store');
        Route::get('/pengguna/{user}/edit', [UserManagementController::class, 'edit'])->whereNumber('user')->name('users.edit');
        Route::put('/pengguna/{user}', [UserManagementController::class, 'update'])->whereNumber('user')->name('users.update');
        Route::patch('/pengguna/{user}/toggle-active', [UserManagementController::class, 'toggleActive'])
            ->whereNumber('user')
            ->name('users.toggle-active');

        Route::get('/motor', [AdminMotorController::class, 'index'])->name('motors.index');
        Route::get('/motor/create', [AdminMotorController::class, 'create'])->name('motors.create');
        Route::post('/motor', [AdminMotorController::class, 'store'])->name('motors.store');
        Route::get('/motor/{motor}/edit', [AdminMotorController::class, 'edit'])->whereNumber('motor')->name('motors.edit');
        Route::put('/motor/{motor}', [AdminMotorController::class, 'update'])->whereNumber('motor')->name('motors.update');
        Route::patch('/motor/{motor}/status', [AdminMotorController::class, 'toggleStatus'])
            ->whereNumber('motor')
            ->name('motors.toggle-status');
        Route::delete('/motor/{motor}', [AdminMotorController::class, 'destroy'])
            ->whereNumber('motor')
            ->name('motors.destroy');

        Route::get('/pengaturan', [ShowroomSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/pengaturan', [ShowroomSettingController::class, 'update'])->name('settings.update');
    });

// Panel Kasir Penjualan (Operasional Transaksi, Nota, & Status Booking Unit)
Route::prefix('kasir')
    ->name('kasir.')
    ->middleware(['auth', 'active', 'role:kasir'])
    ->group(function (): void {
        Route::get('/', fn (): RedirectResponse => redirect()->route('kasir.dashboard'))->name('index');
        Route::get('/dashboard', [KasirDashboardController::class, 'index'])->name('dashboard');

        Route::get('/transaksi', [KasirTransactionController::class, 'index'])->name('transactions.index');
        Route::get('/transaksi/create', [KasirTransactionController::class, 'create'])->name('transactions.create');
        Route::post('/transaksi', [KasirTransactionController::class, 'store'])->name('transactions.store');
        Route::get('/transaksi/{transaction}', [KasirTransactionController::class, 'show'])
            ->whereNumber('transaction')
            ->name('transactions.show');

        Route::get('/motor', [KasirMotorController::class, 'index'])->name('motors.index');
        Route::patch('/motor/{motor}/status', [KasirMotorController::class, 'toggleStatus'])
            ->whereNumber('motor')
            ->name('motors.toggle-status');
    });

// Panel Owner Showroom (Dashboard Finansial, Laporan Keuangan, & Pemantauan Read-Only)
Route::prefix('owner')
    ->name('owner.')
    ->middleware(['auth', 'active', 'role:owner'])
    ->group(function (): void {
        Route::get('/', fn (): RedirectResponse => redirect()->route('owner.dashboard'))->name('index');
        Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');

        Route::get('/laporan', [OwnerReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/export-excel', [OwnerReportController::class, 'exportExcel'])->name('reports.export');

        Route::get('/transaksi', [OwnerTransactionController::class, 'index'])->name('transactions.index');
        Route::get('/transaksi/{transaction}', [OwnerTransactionController::class, 'show'])
            ->whereNumber('transaction')
            ->name('transactions.show');

        Route::get('/motor', [OwnerMotorController::class, 'index'])->name('motors.index');
    });
