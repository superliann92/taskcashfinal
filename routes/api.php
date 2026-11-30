<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

// Ruta publica de autenticacion

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');

// Rutas protegidas mediante Sanctum

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', [
        AuthController::class,
        'perfil'
    ]);

    Route::post('/logout', [
        AuthController::class,
        'logout'
    ]);

});
