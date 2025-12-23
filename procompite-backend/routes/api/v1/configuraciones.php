<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\ConfiguracionController;

Route::prefix('configuracion')->middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/', [ConfiguracionController::class, 'index']);
    Route::get('/{key}', [ConfiguracionController::class, 'show']);
    Route::post('/', [ConfiguracionController::class, 'store']);
    Route::put('/{key}', [ConfiguracionController::class, 'update']);
    Route::delete('/{key}', [ConfiguracionController::class, 'destroy']);
});
