<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;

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


// …permisos y roles

Route::middleware(['auth','verified','role:admin'])->group(function () {
    // ROLES
    Route::get('/roles',                [RoleController::class, 'index'])->name('roles.index');
    Route::post('/roles',               [RoleController::class, 'store'])->name('roles.store');
    Route::put('/roles/{role}',         [RoleController::class, 'update'])->name('roles.update');
    Route::delete('/roles/{role}',      [RoleController::class, 'destroy'])->name('roles.destroy');
    Route::put('/roles/{role}/permisos',[RoleController::class, 'syncPermissions'])->name('roles.sync');

    // PERMISOS
    Route::get('/permisos',                    [PermissionController::class, 'index'])->name('permissions.index');
    Route::post('/permisos',                   [PermissionController::class, 'store'])->name('permissions.store');
    Route::put('/permisos/{permission}',       [PermissionController::class, 'update'])->name('permissions.update');
    Route::delete('/permisos/{permission}',    [PermissionController::class, 'destroy'])->name('permissions.destroy');
});



});






