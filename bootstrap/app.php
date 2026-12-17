<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use App\Console\Commands\PromoteUserToAdmin;
use App\Http\Middleware\EnsureAdmin;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withCommands([PromoteUserToAdmin::class])
    ->withMiddleware(function (Middleware $middleware): void {
        if (env('APP_ENV', 'production') === 'local') {
            $middleware->trustProxies(at: '*');
        }

        $middleware->alias(['admin' => EnsureAdmin::class]);
        $middleware->redirectUsersTo(
            fn (Request $request) => $request->user()?->is_admin ? '/admin' : '/dashboard',
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
