<?php

use App\Http\Controllers\Admin\AdminindexController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PermissionController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => to_route('login'));

// Login & Logout
Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout')->middleware('auth');

// ─── ADMIN ────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [AdminindexController::class, 'index'])->name('index');
    Route::resource('user', AdminUserController::class);
    Route::resource('roles', RoleController::class);
    Route::resource('permissions', PermissionController::class);
});

// ─── KARYAWAN ─────────────────────────────────────────────
Route::prefix('karyawan')->name('karyawan.')->middleware(['auth', 'role:karyawan'])->group(function () {
    Route::resource('barang', App\Http\Controllers\Karyawan\BarangController::class);
});

// ─── KASIR ────────────────────────────────────────────────
Route::prefix('kasir')->name('kasir.')->middleware(['auth', 'role:kasir'])->group(function () {
    Route::resource('penjualan', App\Http\Controllers\Kasir\PenjualanController::class);
});
