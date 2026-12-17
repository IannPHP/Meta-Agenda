<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // No servidor o site fica atrás de um proxy com HTTPS (Caddy): confiar nele
        // para os links e formulários saírem em https.
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'admin.only' => \App\Http\Middleware\EnsureIsAdmin::class,
        ]);

        // Sem esta linha, quem acessa uma página protegida sem estar logado
        // (ou com a sessão expirada) recebia erro 500 "Route [login] not defined".
        $middleware->redirectGuestsTo(fn () => route('login.coordenador'));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
