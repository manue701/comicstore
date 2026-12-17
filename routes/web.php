<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\SesionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VentaController;

// Solo para quien NO ha iniciado sesión
Route::middleware('guest')->group(function () {
    Route::get('/login', [SesionController::class, 'create'])->name('login');
    Route::post('/login', [SesionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

// Solo para quien SÍ inició sesión
Route::middleware('auth')->group(function () {
    Route::get('/', fn() => view('inicio'))->name('inicio');
    Route::post('/logout', [SesionController::class, 'destroy'])->name('logout');

    // Solo administrador
    Route::middleware('rol:administrador')->group(function () {
        Route::resource('clientes', ClienteController::class)
            ->only(['destroy']);

        Route::resource('usuarios', UsuarioController::class)
            ->parameters(['usuarios' => 'usuario'])
            ->except(['show']);

        Route::resource('empleados', EmpleadoController::class)
            ->except(['destroy']);

        Route::patch(
            'empleados/{empleado}/estado',
            [EmpleadoController::class, 'cambiarEstado']
        )->name('empleados.estado');
    });

    // Administrador y atención al cliente
    Route::middleware('rol:administrador,atencion_cliente')->group(function () {
        Route::resource('clientes', ClienteController::class)
            ->only(['create', 'store', 'edit', 'update']);
    });

    // Administrador y vendedor
    Route::middleware('rol:administrador,vendedor')->group(function () {
        Route::resource('ventas', VentaController::class)
            ->except(['destroy']);

        Route::patch(
            'ventas/{venta}/estado',
            [VentaController::class, 'cambiarEstado']
        )->name('ventas.estado');
    });

    // Cualquier usuario con sesión (va al final)
    Route::resource('clientes', ClienteController::class)
        ->only(['index', 'show']);
});
