<?php

use Http\Discovery\Exception\NotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
            $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        if (config('app.debug')) {
            return;
        }

        $exceptions->render(function (QueryException $e, Request $request) {
            return response()->json(['message' => __('Unprocessable Entity')], 422);
        });

        $exceptions->render(function (RequestException $e, Request $request) {
            return response()->json(['message' => __('Bad Gateway')], 502);
        });

        $exceptions->render(function (ConnectionException $e, Request $request) {
            return response()->json(['message' => __('Service Unavailable')], 503);
        });

        $exceptions->render(function (NotFoundException $e, Request $request) {
            return response()->json(['message' => $e->getMessage()], 404);
        });
    })->create();
