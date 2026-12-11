<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\HabitacionController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ServicioController;
    use App\Http\Controllers\ReservacionController;

Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login')
    ->middleware('guest');

Route::post('/login', [LoginController::class, 'login'])
    ->middleware(['guest', 'throttle:6,1']);

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('inicio');
    })->name('inicio');
    Route::resource('clientes', ClienteController::class);
    Route::resource('habitaciones', HabitacionController::class)
        ->parameters(['habitaciones' => 'habitacion']);
    Route::resource('servicios', ServicioController::class);
    Route::resource('reservaciones', ReservacionController::class)
    ->only(['index', 'create', 'store', 'show'])
    ->parameters(['reservaciones' => 'reservacion']);
    Route::resource('reservaciones', ReservacionController::class)
    ->only(['index', 'create', 'store', 'show', 'destroy'])
    ->parameters(['reservaciones' => 'reservacion']);

    Route::patch('reservaciones/{reservacion}/cancelar', [ReservacionController::class, 'cancelar'])
        ->name('reservaciones.cancelar');
    Route::patch('reservaciones/{reservacion}/finalizar', [ReservacionController::class, 'finalizar'])
        ->name('reservaciones.finalizar');
});