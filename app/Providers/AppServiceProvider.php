<?php

namespace App\Providers;

use Carbon\CarbonInterval;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;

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
        if ($this->app->environment('production') || $this->app->environment('testing')) {
            URL::forceScheme('https');
        }

        Route::macro('apiResourceExtended', function (string $uri, $controller) {
            Route::get($uri, [$controller, 'index'])->name("$uri.index");
            Route::post($uri, [$controller, 'store'])->name("$uri.store");
            Route::get("$uri/{id}", [$controller, 'show'])->name("$uri.show");
            Route::put("$uri/{id}", [$controller, 'update'])->name("$uri.update");
            Route::delete("$uri/{id}", [$controller, 'destroy'])->name("$uri.destroy");
            Route::put("$uri/{id}/restore", [$controller, 'restore'])->name("$uri.restore");
        });

        Passport::tokensExpireIn(CarbonInterval::seconds(30));
        Passport::refreshTokensExpireIn(CarbonInterval::seconds(30));
        Passport::personalAccessTokensExpireIn(CarbonInterval::seconds(30));
    }
}
