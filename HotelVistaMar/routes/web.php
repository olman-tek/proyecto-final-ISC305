<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\HabitacionController;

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

Route::get('/habitaciones', [HabitacionController::class, 'index'])
    ->name('habitaciones.index');

Route::resource('habitaciones', HabitacionController::class)
    ->parameters(['habitaciones' => 'habitacion'])
    ->only(['index', 'create', 'store']);

Route::resource('habitaciones', HabitacionController::class)
    ->parameters(['habitaciones' => 'habitacion'])
    ->only(['index', 'create', 'store', 'show']);
});