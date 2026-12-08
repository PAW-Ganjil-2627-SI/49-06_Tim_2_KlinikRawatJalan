
<?php

use App\Http\Controllers\Api\DokterController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {

    Route::apiResource('dokter', DokterController::class)
        ->only(['index', 'store', 'show']);

    Route::middleware('auth:sanctum')->group(function () {

        Route::put('/dokter/{dokter}', [DokterController::class, 'update'])
            ->middleware('role:admin,petugas')
            ->can('update', 'dokter')
            ->name('dokter.update');

        Route::delete('/dokter/{dokter}', [DokterController::class, 'destroy'])
            ->middleware('role:admin')
            ->can('delete', 'dokter')
            ->name('dokter.destroy');
    });
});
