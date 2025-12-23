<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Rutas que devuelven vistas del frontend o páginas del sistema
|
*/

// Página principal (si usas Vue/Quasar por SPA)
Route::get('/', function () {
    return view('welcome');
});

// Ruta de prueba
Route::get('/status', function () {
    return "Web OK - PROCOMPITE";
});

// Si vas a usar Vue como SPA:
Route::get('/{any}', function () {
    return view('welcome');
})->where('any', '.*');
