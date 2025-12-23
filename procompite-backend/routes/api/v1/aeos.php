<?php

use App\Http\Controllers\Api\V1\AEOController;

/* ====== PÚBLICAS ====== */
Route::get('/aeos/publicos', [AEOController::class, 'publicos']);
Route::get('/aeos/publicos/{aeo}', [AEOController::class, 'show']);

/* ====== PROTEGIDAS ====== */
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/aeos', [AEOController::class, 'index']);
    Route::post('/aeos', [AEOController::class, 'store']);
    Route::put('/aeos/{aeo}', [AEOController::class, 'update']);
    Route::delete('/aeos/{aeo}', [AEOController::class, 'destroy']);

    Route::post('/aeos/{aeo}/estado', [AEOController::class, 'cambiarEstado']);
    Route::post('/aeos/{aeo}/destacar', [AEOController::class, 'destacar']);
    Route::post('/aeos/{aeo}/quitar-destacado', [AEOController::class, 'quitarDestacado']);
});
