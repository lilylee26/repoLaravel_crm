<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;

// Home -> login
Route::get('/', fn () => redirect()->route('login'))->name('home');

// Dashboard (todos los autenticados / verificados)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Usuarios:
// - admin y gerente pueden VER
// - solo admin puede crear/editar/eliminar
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/usuarios', [UserController::class, 'index'])
        ->middleware('role:admin|gerente')
        ->name('users.index');

    Route::post('/usuarios', [UserController::class, 'store'])
        ->middleware('role:admin')
        ->name('users.store');

    Route::put('/usuarios/{user}', [UserController::class, 'update'])
        ->middleware('role:admin')
        ->name('users.update');

    Route::delete('/usuarios/{user}', [UserController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('users.destroy');

    Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/usuarios', [App\Http\Controllers\UserController::class, 'index'])->name('usuarios.index');
Route::get('/usuarios/export', [UserController::class, 'export'])->name('usuarios.export'); // CSV
});

});
