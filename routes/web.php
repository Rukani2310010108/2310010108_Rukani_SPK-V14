<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\KriteriaSmartController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\MinMaxController;
use App\Http\Controllers\KadaluarsaController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SmartController;
use Illuminate\Support\Facades\Route;

// Rute untuk Guest (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login']);

    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register']);
});

// Rute Logout (Harus Login Dulu)
Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Ruang Lingkup Hak Akses: ADMIN
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('admin/dashboard', [\App\Http\Controllers\DashboardController::class, 'admin'])->name('admin.dashboard');

    Route::resource('admin/users', UserController::class, ['as' => 'admin'])->except(['show']);

    Route::resource('admin/obats', ObatController::class, ['as' => 'admin'])->except(['show']);

    Route::resource('admin/kriteria', KriteriaSmartController::class, [
        'as' => 'admin',
        'parameters' => ['kriteria' => 'kriterium'] // Memastikan binding modelnya rapi
    ])->except(['show']);

    Route::get('admin/reports', [ReportController::class, 'index'])->name('admin.reports.index');
    Route::post('admin/reports/obat', [ReportController::class, 'cetakObat'])->name('admin.reports.obat');
    Route::post('admin/reports/penjualan', [ReportController::class, 'cetakPenjualan'])->name('admin.reports.penjualan');
    Route::post('admin/reports/minmax', [ReportController::class, 'cetakMinMax'])->name('admin.reports.minmax');
    Route::post('admin/reports/smart', [ReportController::class, 'cetakSmart'])->name('admin.reports.smart');
});

// Ruang Lingkup Hak Akses: APOTEKER
Route::middleware(['auth', 'role:apoteker'])->group(function () {
    Route::get('apoteker/dashboard', [\App\Http\Controllers\DashboardController::class, 'apoteker'])->name('apoteker.dashboard');

    Route::resource('apoteker/penjualan', PenjualanController::class, ['as' => 'apoteker'])->except(['show', 'edit', 'update']);
});

Route::middleware(['auth'])->group(function () {
    Route::get('/monitoring-minmax', [MinMaxController::class, 'index'])->name('minmax.index');

    Route::get('/monitoring-kadaluarsa', [KadaluarsaController::class, 'index'])->name('kadaluarsa.index');

    Route::get('/analisis-smart', [SmartController::class, 'index'])->name('smart.index');
});

// Fallback jika mengakses root url '/'
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('apoteker.dashboard');
    }
    return redirect()->route('login');
});
