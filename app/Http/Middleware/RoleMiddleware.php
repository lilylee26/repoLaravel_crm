<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();

        // Si el usuario tiene rol permitido
        if ($user->hasAnyRole($roles)) {
            return $next($request);
        }

        // Si no tiene permiso, redirigir al dashboard
        return redirect('/dashboard')->with('error', 'No tienes permiso para acceder a esta página.');
    }
}
