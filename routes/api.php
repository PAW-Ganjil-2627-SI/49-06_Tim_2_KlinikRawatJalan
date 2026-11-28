<?php

use App\Http\Controllers\Api\PasienController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::apiResource('pasien', PasienController::class);
});
