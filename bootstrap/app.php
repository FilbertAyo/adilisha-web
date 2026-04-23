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
    ->withMiddleware(function (Middleware $middleware): void {
        // Add optimization and tracking middleware for all web requests
        $middleware->web(append: [
            \App\Http\Middleware\OptimizeMiddleware::class,
            \App\Http\Middleware\TrackPageViews::class,
        ]);

        $middleware->alias([
            'interview.session' => \App\Http\Middleware\EnsureInterviewSessionAccess::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
