<?php

use Http\Discovery\Exception\NotFoundException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');

        $middleware->validateCsrfTokens(except: [
            'oauth/token',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        if (config('app.debug')) {
            return;
        }

        $exceptions->render(function (QueryException $e) {
            return response()->json([
                'error' => __('Unprocessable Entity'),
                'message' => $e->getMessage(),
            ], 422);
        });

        $exceptions->render(function (RequestException $e) {
            return response()->json([
                'error' => __('Bad Gateway'),
                'message' => $e->getMessage(),
            ], 502);
        });

        $exceptions->render(function (ConnectionException $e) {
            return response()->json([
                'error' => __('Service Unavailable'),
                'message' => $e->getMessage(),
            ], 503);
        });

        $exceptions->render(function (NotFoundException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 404);
        });

        $exceptions->render(function (AuthorizationException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 403);
        });
    })->create();
