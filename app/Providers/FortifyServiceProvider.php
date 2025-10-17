<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Si usas Blade para las vistas de login/registro:
        Fortify::loginView(fn () => view('auth.login'));
        // (si no tienes la vista, puedes comentar la línea de arriba)

        // === Rate limiters que faltaban ===
        RateLimiter::for('login', function (Request $request) {
            // 5 intentos por minuto por combinación email+IP
            $email = (string) $request->input('email');
            return Limit::perMinute(5)->by($email.$request->ip());
        });

        RateLimiter::for('two-factor', function (Request $request) {
            // 5 intentos por minuto por sesión
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });
    }
}
