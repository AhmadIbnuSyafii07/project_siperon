<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/', fn () => redirect()->route('admin.dashboard'));

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::view('/petani', 'admin.dashboard')->name('petani.index');
        Route::view('/verifikasi-petani', 'admin.dashboard')->name('verifikasi.index');
        Route::view('/operator', 'admin.dashboard')->name('operator.index');
        Route::view('/harga-tbs', 'admin.dashboard')->name('harga.index');
        Route::view('/kebijakan-pinjaman', 'admin.dashboard')->name('kebijakan.index');
        Route::view('/persetujuan-pinjaman', 'admin.dashboard')->name('pinjaman.index');
        Route::view('/pengumuman', 'admin.dashboard')->name('pengumuman.index');
        Route::view('/laporan', 'admin.dashboard')->name('laporan.index');
        Route::view('/log-aktivitas', 'admin.dashboard')->name('log.index');
        Route::view('/konfigurasi', 'admin.dashboard')->name('konfigurasi.index');
    });