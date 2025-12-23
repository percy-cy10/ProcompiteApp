<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\DocumentoController;

// ========================
// DOCUMENTOS - RUTAS PROTEGIDAS
// ========================
Route::middleware(['auth:sanctum'])->group(function () {

    // CRUD Básico
    Route::get('/documentos', [DocumentoController::class, 'index']);
    Route::get('/documentos/{documento}', [DocumentoController::class, 'show']);
    Route::post('/documentos', [DocumentoController::class, 'store']);
    Route::put('/documentos/{documento}', [DocumentoController::class, 'update']);
    Route::delete('/documentos/{documento}', [DocumentoController::class, 'destroy']);

    // Documentos polimórficos por modelo
    Route::get('/comunicados/{comunicado}/documentos', [DocumentoController::class, 'porComunicado']);
    Route::post('/comunicados/{comunicado}/documentos', [DocumentoController::class, 'storeComunicado']);

    Route::get('/convocatorias/{convocatoria}/documentos', [DocumentoController::class, 'porConvocatoria']);
    Route::post('/convocatorias/{convocatoria}/documentos', [DocumentoController::class, 'storeConvocatoria']);

    Route::get('/aeos/{aeo}/documentos', [DocumentoController::class, 'porAEO']);
    Route::post('/aeos/{aeo}/documentos', [DocumentoController::class, 'storeAEO']);

    // Descargar documento
    Route::get('/documentos/{documento}/descargar', [DocumentoController::class, 'descargar']);
});
