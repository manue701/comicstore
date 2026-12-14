<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\SesionController;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::resource('clientes', ClienteController::class);


Route::resource('empleados', EmpleadoController::class)
    ->except(['destroy']);

Route::patch(
    'empleados/{empleado}/estado',
    [EmpleadoController::class, 'cambiarEstado']
)
    ->name('empleados.estado');

Route::get('/login', [SesionController::class, 'create'])->name('login');
Route::post('/login', [SesionController::class, 'store'])->name('login.store');
Route::post('/logout', [SesionController::class, 'destroy'])->name('logout');
