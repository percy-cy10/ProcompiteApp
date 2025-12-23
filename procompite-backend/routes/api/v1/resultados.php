<?php
// routes/api/v1/resultados.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\ResultadoController;

// ============ RESULTADOS ============

// Rutas públicas
Route::get('/resultados/publicos', [ResultadoController::class, 'publicos']);
Route::get('/resultados/ranking', [ResultadoController::class, 'ranking']);
Route::get('/resultados/{resultado}', [ResultadoController::class, 'show']);

// Rutas protegidas
Route::middleware(['auth:sanctum'])->group(function () {

    // CRUD básico
    Route::get('/resultados', [ResultadoController::class, 'index']);
    Route::post('/resultados', [ResultadoController::class, 'store']);
    Route::put('/resultados/{resultado}', [ResultadoController::class, 'update']);
    Route::delete('/resultados/{resultado}', [ResultadoController::class, 'destroy']);

    // Rutas adicionales
    Route::get('/resultados/estadisticas', [ResultadoController::class, 'estadisticas']);
    Route::post('/resultados/exportar', [ResultadoController::class, 'exportar']);
    Route::post('/resultados/{resultado}/finalizar', [ResultadoController::class, 'marcarComoFinal']);
    Route::get('/resultados/{resultado}/grafico', [ResultadoController::class, 'generarGrafico']);
    Route::get('/resultados/{resultado}/auditoria', [ResultadoController::class, 'auditoria']);
    Route::get('/resultados/{resultado}/descargar', [ResultadoController::class, 'descargarAdjunto']);

    // Comunicados asociados
    Route::post('/resultados/{resultado}/comunicado', [ResultadoController::class, 'crearComunicado']);

    // Eliminación y restauración
    Route::post('/resultados/{id}/restaurar', [ResultadoController::class, 'restore']);
    Route::delete('/resultados/{id}/force', [ResultadoController::class, 'forceDestroy']);
});
