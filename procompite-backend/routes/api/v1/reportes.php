<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\ReporteController;

Route::prefix('reportes')->middleware(['auth:sanctum'])->group(function () {
    Route::get('/planes-por-estado', [ReporteController::class, 'planesPorEstado']);
    Route::get('/evaluaciones-por-evaluador', [ReporteController::class, 'evaluacionesPorEvaluador']);
    Route::get('/planes-por-estado/export/pdf', [ReporteController::class, 'planesPorEstadoPdf']);
    Route::get('/planes-por-estado/export/excel', [ReporteController::class, 'planesPorEstadoExcel']);
});
