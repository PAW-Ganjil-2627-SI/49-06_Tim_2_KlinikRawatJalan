<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Scheme;
use App\Http\Controllers\Tabel_ObatController;

Route::get('/', [Tabel_ObatController::class, 'index']);

Route::get('/tes-koneksi', function () {
    try {
        DB::connection()->getPdo();
        return "DB BERHASIL CONNECT";
    } catch (\Exception $e) {
        return "DB GAGAL CONNECT: " . $e->getMessage();
    }
})->withoutMiddleware('web');

Route::get('/data-obat', [Tabel_ObatController::class, 'index'])->name('tabel_obat.index');
Route::get('/obat/tambah', [Tabel_ObatController::class, 'tambah'])->name('tabel_obat.tambah');
Route::post('/obat/simpan', [Tabel_ObatController::class, 'store'])->name('tabel_obat.store');
Route::get('/obat/edit/{id}', [Tabel_ObatController::class, 'edit'])->name('tabel_obat.edit');
Route::put('/obat/update/{id}', [Tabel_ObatController::class, 'update'])->name('tabel_obat.update');
Route::delete('/obat/hapus/{id}', [Tabel_ObatController::class, 'destroy'])->name('tabel_obat.destroy');