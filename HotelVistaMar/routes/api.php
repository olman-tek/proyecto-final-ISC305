<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\HabitacionController as HabitacionApiController;
use App\Http\Controllers\Api\ClienteController as ClienteApiController;
use App\Http\Controllers\Api\ServicioController as ServicioApiController;

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:6,1');

Route::middleware(['auth:sanctum', 'throttle:60,1'])
    ->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::apiResource('habitaciones', HabitacionApiController::class)
            ->parameters(['habitaciones' => 'habitacion'])
            ->names('api.habitaciones');
        Route::apiResource('clientes', ClienteApiController::class)
            ->names('api.clientes');
        Route::apiResource('servicios', ServicioApiController::class)
            ->names('api.servicios');
    });