    <?php

    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\Api\V1\ComunicadoController;

    // ========================
    // COMUNICADOS - RUTAS PÚBLICAS
    // ========================
    Route::get('/comunicados/publicos', [ComunicadoController::class, 'publicos']);
    Route::get('/comunicados/recientes', [ComunicadoController::class, 'recientes']);
    Route::get('/comunicados/publicos/{comunicado}', [ComunicadoController::class, 'show']);


    // ========================
    // COMUNICADOS - RUTAS PROTEGIDAS
    // ========================
    Route::middleware(['auth:sanctum'])->group(function () {

        // CRUD
        Route::get('/comunicados', [ComunicadoController::class, 'index']);
        Route::post('/comunicados', [ComunicadoController::class, 'store']);
        Route::put('/comunicados/{comunicado}', [ComunicadoController::class, 'update']);
        Route::delete('/comunicados/{comunicado}', [ComunicadoController::class, 'destroy']);

        // Restaurar y eliminar permanente
        Route::post('/comunicados/{id}/restore', [ComunicadoController::class, 'restore']);
        Route::delete('/comunicados/{id}/force', [ComunicadoController::class, 'forceDestroy']);

        // Estados
        Route::post('/comunicados/{comunicado}/cambiar-estado', [ComunicadoController::class, 'cambiarEstado']);
        Route::post('/comunicados/{comunicado}/destacar', [ComunicadoController::class, 'marcarDestacado']);
        Route::post('/comunicados/{comunicado}/quitar-destacado', [ComunicadoController::class, 'quitarDestacado']);

        // Auditoría / estadísticas
        Route::get('/comunicados/{comunicado}/auditoria', [ComunicadoController::class, 'auditoria']);
        Route::get('/comunicados/{comunicado}/estadisticas', [ComunicadoController::class, 'estadisticasVistas']);

        // Archivos
        Route::get('/comunicados/{comunicado}/descargar', [ComunicadoController::class, 'descargarAdjunto']);
        Route::post('/comunicados/{comunicado}/galeria', [ComunicadoController::class, 'subirImagenesGaleria']);
    });
