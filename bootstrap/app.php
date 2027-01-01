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
        $middleware->validateCsrfTokens(except: [
            'switch-portal/verify',
            'switch-portal/*',
            '/switch-portal/verify',
        ]);
        $middleware->web(append: [
            \App\Http\Middleware\DynamicDatabaseMiddleware::class,
        ]);
        $middleware->prependToPriorityList(
            \Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests::class,
            \App\Http\Middleware\DynamicDatabaseMiddleware::class
        );
        $middleware->prependToPriorityList(
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\DynamicDatabaseMiddleware::class
        );
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
