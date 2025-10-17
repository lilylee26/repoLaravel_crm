<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    public function share(Request $request): array
    {
        return [
            // usuario autenticado (minimo)
            'auth' => [
                'user' => fn () => $request->user()
                    ? $request->user()->only('id','name','email')
                    : null,
                'roles' => fn () => $request->user()
                    ? $request->user()->getRoleNames()
                    : [],
            ],

            // mensajes flash
            'flash' => [
                'success' => fn () => session('success'),
                'error'   => fn () => session('error'),
            ],
        ];
    }
}
