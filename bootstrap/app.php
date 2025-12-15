<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request; // <--- 1. IMPORTANTE: Agrega esta línea

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Tu alias existente
        $middleware->alias(['admin' => \App\Http\Middleware\Admin::class]);

        // 2. AGREGA ESTO: Redirige a los invitados a 'user.login' en lugar de 'login'
        $middleware->redirectGuestsTo(fn(Request $request) => route('user.login'));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
