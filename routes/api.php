<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\PeralatanController;
use App\Http\Controllers\PeminjamanController;

Route::middleware('api')->group(function () {
    Route::apiResource('penggunas', PenggunaController::class);
    Route::apiResource('peralatan', PeralatanController::class);
    Route::apiResource('peminjaman', PeminjamanController::class);
});
