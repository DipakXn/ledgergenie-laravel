<?php

use App\Support\Maintenance\MaintenanceRouteExclusions;
use App\Services\Redirects\RedirectMatcher;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->replace(
            \Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance::class,
            \App\Http\Middleware\PreventRequestsDuringMaintenance::class,
        );
        $middleware->preventRequestsDuringMaintenance(
            MaintenanceRouteExclusions::paths(),
        );
        $middleware->encryptCookies(except: [
            'laravel_maintenance',
        ]);
        $middleware->append(\App\Http\Middleware\EnsureTrailingSlash::class);
        $middleware->web(append: [
            \App\Http\Middleware\TrackVisitor::class,
            \App\Http\Middleware\SetPerformanceCacheHeaders::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (NotFoundHttpException $exception, Request $request) {
            return app(RedirectMatcher::class)->responseFor($request);
        });
    })->create();
