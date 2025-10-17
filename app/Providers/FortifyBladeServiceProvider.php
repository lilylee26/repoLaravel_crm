<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;

class FortifyBladeServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Login
        Fortify::loginView(fn () => view('auth.login'));

        // (Opcional) Registro
        // Fortify::registerView(fn () => view('auth.register'));

        // (Opcional) Reset password
        // Fortify::requestPasswordResetLinkView(fn () => view('auth.forgot-password'));
        // Fortify::resetPasswordView(fn ($request) => view('auth.reset-password', [
        //     'email' => $request->email,
        //     'token' => $request->route('token'),
        // ]));
    }
}
