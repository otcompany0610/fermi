<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Route::macro('apiResourceExtended', function (string $uri, $controller) {
            Route::get($uri, [$controller, 'index']);
            Route::post($uri, [$controller, 'store']);
            Route::get("$uri/{id}", [$controller, 'show']);
            Route::put("$uri/{id}", [$controller, 'update']);
            Route::delete("$uri/{id}", [$controller, 'destroy']);
            Route::put("$uri/{id}/restore", [$controller, 'restore']);
        });
    }
}
