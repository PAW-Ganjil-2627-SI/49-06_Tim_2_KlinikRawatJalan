
<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ObatController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {

    // Tanpa token
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')->name('login');

    Route::apiResource('obat', ObatController::class)
        ->only(['index', 'store', 'show']);

    // Wajib token
    Route::middleware('auth:sanctum')->group(function () {

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');

        Route::put('/obat/{obat}', [ObatController::class, 'update'])
            ->middleware('role:admin,petugas')
            ->can('update', 'obat')
            ->name('obat.update');

        Route::delete('/obat/{obat}', [ObatController::class, 'destroy'])
            ->middleware('role:admin')
            ->can('delete', 'obat')
            ->name('obat.destroy');
    });
});
