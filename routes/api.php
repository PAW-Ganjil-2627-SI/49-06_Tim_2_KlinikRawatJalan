<?php

use App\Http\Controllers\Api\RuangController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::apiResource('ruang', RuangController::class);
});

Route::get('/pasiens-public', function () {
    return response()->json(\App\Models\Pasien::all());
});