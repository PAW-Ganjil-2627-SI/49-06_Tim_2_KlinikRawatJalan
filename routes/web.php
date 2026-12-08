<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DokterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dokter.index');
});

// hanya untuk yang BELUM login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// hanya untuk yang SUDAH login (Guest otomatis dilempar ke halaman login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Admin & Petugas: lihat, tambah, ubah
    Route::resource('dokter', DokterController::class)->except(['show', 'destroy']);

    // Admin saja: hapus
    Route::delete('/dokter/{id}', [DokterController::class, 'destroy'])
        ->name('dokter.destroy')
        ->middleware('role:admin');
});