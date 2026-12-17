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
        // Endereços que só aceitam envio de formulário (buscar, sair, salvar...) davam
        // "405 Method Not Allowed" quando abertos direto, ao atualizar a página ou voltar
        // no celular. Em vez do erro, leva para a tela certa daquela área.
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException $e, \Illuminate\Http\Request $request) {
            if (! $request->isMethod('GET') && ! $request->isMethod('HEAD')) {
                return null;
            }
            $partes = explode('/', trim($request->path(), '/'));
            $area = $partes[0] ?? '';
            $destino = match ($area) {
                'aluno' => session('turma_id') ? '/aluno/dashboard' : '/aluno',
                'professor' => session('professor_id') ? '/professor/dashboard' : '/professor',
                'coordenador' => isset($partes[1]) ? '/coordenador/'.$partes[1] : '/coordenador/dashboard',
                'admin' => '/admin/dashboard',
                'login' => '/login/coordenador',
                default => '/',
            };

            return redirect($destino);
        });
    })->create();
