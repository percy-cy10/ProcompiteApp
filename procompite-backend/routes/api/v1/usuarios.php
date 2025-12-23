<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\UserController;

Route::prefix('usuarios')->middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/', [UserController::class, 'index']);
    Route::post('/', [UserController::class, 'store']);
    Route::get('/{id}', [UserController::class, 'show']);
    Route::put('/{id}', [UserController::class, 'update']);
    Route::delete('/{id}', [UserController::class, 'destroy']);

    Route::post('/{id}/assign-role', [UserController::class, 'assignRole']);
    Route::post('/{id}/activate', [UserController::class, 'activate']);
    Route::post('/{id}/deactivate', [UserController::class, 'deactivate']);
});
