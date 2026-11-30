<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Halaman awal diarahkan ke dashboard, kalau belum login otomatis ke halaman login.
Route::get('/', fn () => redirect()->route('dashboard'));

// Halaman login hanya untuk yang belum masuk.
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

// Semua halaman di bawah ini wajib login.
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('kategori', KategoriController::class)->except('show');
    Route::resource('buku', BukuController::class)->except('show');
    Route::resource('anggota', AnggotaController::class)
        ->parameters(['anggota' => 'anggota'])
        ->except('show');
    Route::resource('peminjaman', PeminjamanController::class)->except('show');

    // Kelola akun hanya untuk admin.
    Route::middleware('role:admin')->group(function () {
        Route::resource('user', UserController::class)->except('show');
    });
});
