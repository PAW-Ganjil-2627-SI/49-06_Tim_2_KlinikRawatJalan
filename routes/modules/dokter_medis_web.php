<?php

use App\Http\Controllers\DokterController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::resource('dokter', DokterController::class)->except(['show', 'destroy']);
    Route::delete('/dokter/{id}', [DokterController::class, 'destroy'])->name('dokter.destroy')->middleware('role:admin');
});
