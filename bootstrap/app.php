<?php

use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        // ...
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role'               => RoleMiddleware::class,
            'role' => \App\Http\Middleware\RoleMiddleware::class,

            'permission'         => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
            \App\Http\Middleware\HandleInertiaRequests::class, // si existe, no estorba
        ]);
    })
    ->withExceptions(function ($exceptions) {
        //
    })


    
    ->withProviders([
        \App\Providers\FortifyBladeServiceProvider::class, // 👈 aquí
    ])
    ->create();
