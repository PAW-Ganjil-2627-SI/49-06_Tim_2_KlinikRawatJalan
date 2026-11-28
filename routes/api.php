<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DokterController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    // Tanpa token
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')->name('login');

    Route::apiResource('dokter', DokterController::class)
        ->only(['index', 'store', 'show']);

    // Wajib token
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::put('/dokter/{dokter}', [DokterController::class, 'update'])
            ->middleware('role:admin,petugas')
            ->can('update', 'dokter')->name('dokter.update');

        Route::delete('/dokter/{dokter}', [DokterController::class, 'destroy'])
            ->middleware('role:admin')
            ->can('delete', 'dokter')->name('dokter.destroy');
    });
});