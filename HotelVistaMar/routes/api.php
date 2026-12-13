<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\HabitacionController as HabitacionApiController;
use App\Http\Controllers\Api\ClienteController as ClienteApiController;
use App\Http\Controllers\Api\ServicioController as ServicioApiController;
use App\Http\Controllers\Api\ReservacionController as ReservacionApiController;
use App\Http\Controllers\Api\FacturaController as FacturaApiController;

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

        Route::apiResource('reservaciones', ReservacionApiController::class)
            ->parameters(['reservaciones' => 'reservacion'])
            ->names('api.reservaciones');
        Route::patch('reservaciones/{reservacion}/cancelar', [ReservacionApiController::class, 'cancelar'])
            ->name('api.reservaciones.cancelar');
        Route::patch('reservaciones/{reservacion}/finalizar', [ReservacionApiController::class, 'finalizar'])
            ->name('api.reservaciones.finalizar');

        Route::apiResource('facturas', FacturaApiController::class)
            ->names('api.facturas');
        Route::patch('facturas/{factura}/emitir', [FacturaApiController::class, 'emitir'])
            ->name('api.facturas.emitir');
        Route::patch('facturas/{factura}/anular', [FacturaApiController::class, 'anular'])
            ->name('api.facturas.anular');
    });
