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
    ->withMiddleware(function ($middleware) {
        $middleware->web(append: [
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

