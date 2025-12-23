<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\UbigeoController;

Route::prefix('ubigeo')->group(function () {
    // Rutas principales
    Route::get('/todos', [UbigeoController::class, 'todos']);
    Route::get('/{id}', [UbigeoController::class, 'show']);

    // Jerarquía
    Route::get('/departamentos', [UbigeoController::class, 'departamentos']);
    Route::get('/provincias/{cod_dep}', [UbigeoController::class, 'provincias']);
    Route::get('/distritos/{cod_dep}/{cod_prov}', [UbigeoController::class, 'distritos']);

    // Búsqueda y utilidades
    Route::get('/buscar', [UbigeoController::class, 'buscar']);
    Route::get('/jerarquia', [UbigeoController::class, 'jerarquia']);
    Route::get('/lista-select', [UbigeoController::class, 'listaSelect']);
});
