<?php

use App\Http\Controllers\Api\RuangController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::apiResource('ruang', RuangController::class);
});