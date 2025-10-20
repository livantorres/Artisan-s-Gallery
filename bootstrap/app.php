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
        
        // 1. Configuración de Grupos de Middleware (antes $middlewareGroups)
        // Usa el método ->web() o ->api() para agregar middleware a esos grupos.
        // El argumento 'append' se usa para añadir middlewares al final del grupo.
        $middleware->web(append: [
            \App\Http\Middleware\LocalizationMiddleware::class,
        ]);

        // Si quisieras añadir un middleware a la API, sería:
        // $middleware->api(append: [
        //     \App\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        // ]);
        
        // 2. Configuración de Route Middleware (antes $routeMiddleware)
        // Usa el método ->alias() para definir aliases de middleware de ruta.
        $middleware->alias([
            'localization' => \App\Http\Middleware\LocalizationMiddleware::class,
        ]);
        
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();