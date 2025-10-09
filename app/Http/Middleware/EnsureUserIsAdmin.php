<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // Si el usuario no está autenticado o no es admin, se bloquea
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'No tienes permisos para acceder aquí.');
        }

        // Si sí es admin, continúa con la solicitud
        return $next($request);
    }
}
