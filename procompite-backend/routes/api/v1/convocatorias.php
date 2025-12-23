<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\ConvocatoriaController;

Route::prefix('convocatorias')->group(function () {
    // Public routes
    Route::get('/public', [ConvocatoriaController::class, 'publicIndex']);
    Route::get('/public/{convocatoria}', [ConvocatoriaController::class, 'publicShow']);

    // Protected routes
    Route::middleware(['auth:sanctum'])->group(function () {
        Route::get('/', [ConvocatoriaController::class, 'index']);
        Route::post('/', [ConvocatoriaController::class, 'store']);
        Route::get('/{convocatoria}', [ConvocatoriaController::class, 'show']);
        Route::put('/{convocatoria}', [ConvocatoriaController::class, 'update']);
        Route::delete('/{convocatoria}', [ConvocatoriaController::class, 'destroy']);

        Route::post('/{convocatoria}/publish', [ConvocatoriaController::class, 'publish']);
        Route::post('/{convocatoria}/close', [ConvocatoriaController::class, 'close']);
        Route::get('/{convocatoria}/stats', [ConvocatoriaController::class, 'stats']);
    });
});
