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


Route::middleware(['auth', 'verified'])->group(function () {

    // LISTADO y EXPORT (admin y gerente)
    Route::get('/usuarios', [UserController::class, 'index'])
        ->middleware('role:admin|gerente')
        ->name('users.index');

    Route::get('/usuarios/export', [UserController::class, 'export'])
        ->middleware('role:admin|gerente')
        ->name('users.export');

    // CREAR (solo admin)
    Route::post('/usuarios', [UserController::class, 'store'])
        ->middleware('role:admin')
        ->name('users.store');

    // EDITAR (admin y gerente)
    Route::put('/usuarios/{user}', [UserController::class, 'update'])
        ->middleware('role:admin|gerente')
        ->name('users.update');

    // BORRAR (solo admin)
    Route::delete('/usuarios/{user}', [UserController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('users.destroy');





});


