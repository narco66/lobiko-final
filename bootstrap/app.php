<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role'            => \App\Http\Middleware\CheckRole::class,
            'permission'      => \App\Http\Middleware\EnsureHasPermission::class,
            'log.access'      => \App\Http\Middleware\LogAccess::class,
            'profile.complete' => \App\Http\Middleware\EnsureProfileComplete::class,
            // Spatie aliases (also available via package, explicit here for clarity)
            'spatie.role'     => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'spatie.permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'spatie.role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, $request) {
            if ($e->getStatusCode() === 403) {
                if ($request->expectsJson()) {
                    return response()->json(['message' => 'Accès refusé.'], 403);
                }
                return response()->view('errors.403', ['message' => $e->getMessage()], 403);
            }
        });
    })->create();
