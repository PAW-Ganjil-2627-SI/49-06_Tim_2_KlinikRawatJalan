<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\RuangController;
use App\Http\Controllers\Tabel_ObatController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dokter.index');
});

// Belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

// Sudah login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Hak Akses Admin & Petugas (Lihat, Tambah, Edit)
    Route::middleware('role:admin,petugas')->group(function () {
        // 1. Modul Dokter
        Route::resource('dokter', DokterController::class)->except(['show', 'destroy']);

        // 2. Modul Pasien
        Route::resource('pasien', PasienController::class)->except(['destroy']);

        // 3. Modul Katalog Farmasi (Obat)
        Route::get('/data-obat', [Tabel_ObatController::class, 'index'])->name('tabel_obat.index');
        Route::get('/obat/tambah', [Tabel_ObatController::class, 'tambah'])->name('tabel_obat.tambah');
        Route::post('/obat/simpan', [Tabel_ObatController::class, 'store'])->name('tabel_obat.store');
        Route::get('/obat/edit/{id}', [Tabel_ObatController::class, 'edit'])->name('tabel_obat.edit');
        Route::put('/obat/update/{id}', [Tabel_ObatController::class, 'update'])->name('tabel_obat.update');

        // 4. Modul Ruang Poliklinik & Alat Medis
        Route::get('/ruang', [RuangController::class, 'index'])->name('ruang.index');
        Route::get('/ruang/tambah', [RuangController::class, 'createRuang'])->name('ruang.create');
        Route::post('/ruang', [RuangController::class, 'storeRuang'])->name('ruang.store');
        Route::get('/ruang/{id}', [RuangController::class, 'show'])->name('ruang.show');
        Route::get('/ruang/{id}/edit', [RuangController::class, 'editRuang'])->name('ruang.edit');
        Route::put('/ruang/{id}', [RuangController::class, 'updateRuang'])->name('ruang.update');
        Route::post('/ruang/{id}/alat', [RuangController::class, 'storeAlat'])->name('alat.store');
    });

    // Hak Akses Khusus Admin (Hapus Data)
    Route::middleware('role:admin')->group(function () {
        Route::delete('/dokter/{id}', [DokterController::class, 'destroy'])->name('dokter.destroy');
        Route::delete('/pasien/{id}', [PasienController::class, 'destroy'])->name('pasien.destroy');
        Route::delete('/obat/hapus/{id}', [Tabel_ObatController::class, 'destroy'])->name('tabel_obat.destroy');
        Route::delete('/ruang/{id}', [RuangController::class, 'destroyRuang'])->name('ruang.destroy');
        Route::delete('/alat/{id}', [RuangController::class, 'destroyAlat'])->name('alat.destroy');
    });
});

    Route::get('/api/obat', function () {
    return \App\Models\Tabel_Obat::all();
});