<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\EmpleadoController;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::resource('clientes', ClienteController::class);


Route::resource('empleados', EmpleadoController::class)
    ->except(['destroy']);

Route::patch('empleados/{empleado}/estado',
    [EmpleadoController::class, 'cambiarEstado'])
    ->name('empleados.estado');
