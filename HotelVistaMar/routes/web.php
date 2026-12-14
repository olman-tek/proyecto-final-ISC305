<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\HabitacionController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\ReservacionController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\ReporteController;

Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login')
    ->middleware('guest');

Route::post('/login', [LoginController::class, 'login'])
    ->middleware(['guest', 'throttle:6,1']);

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/', InicioController::class)->name('inicio');

    Route::resource('clientes', ClienteController::class);
    Route::resource('habitaciones', HabitacionController::class)
        ->parameters(['habitaciones' => 'habitacion']);
    Route::patch('habitaciones/{habitacion}/limpiar', [HabitacionController::class, 'limpiar'])
        ->name('habitaciones.limpiar');
    Route::patch('habitaciones/{habitacion}/mantenimiento', [HabitacionController::class, 'mantenimiento'])
        ->name('habitaciones.mantenimiento');
    Route::resource('servicios', ServicioController::class);

    Route::resource('reservaciones', ReservacionController::class)
        ->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy'])
        ->parameters(['reservaciones' => 'reservacion']);
    Route::patch('reservaciones/{reservacion}/cancelar', [ReservacionController::class, 'cancelar'])
        ->name('reservaciones.cancelar');
    Route::patch('reservaciones/{reservacion}/finalizar', [ReservacionController::class, 'finalizar'])
        ->name('reservaciones.finalizar');
    Route::post('reservaciones/{reservacion}/facturar', [FacturaController::class, 'generar'])
        ->name('reservaciones.facturar');

    Route::resource('facturas', FacturaController::class)
        ->only(['index', 'show', 'edit', 'update', 'destroy']);
    Route::patch('facturas/{factura}/emitir', [FacturaController::class, 'emitir'])
        ->name('facturas.emitir');
    Route::patch('facturas/{factura}/anular', [FacturaController::class, 'anular'])
        ->name('facturas.anular');
    Route::get('reportes/facturacion', [ReporteController::class, 'facturacion'])
        ->name('reportes.facturacion');
    Route::get('reportes/ocupacion', [ReporteController::class, 'ocupacion'])
        ->name('reportes.ocupacion');
    Route::get('reportes/servicios', [ReporteController::class, 'servicios'])
        ->name('reportes.servicios');
    Route::get('reportes/reservaciones-canal', [ReporteController::class, 'reservacionesPorCanal'])
        ->name('reportes.reservaciones-canal');
});
