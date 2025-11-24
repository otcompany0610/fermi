<?php

namespace Modules\ReceivedXml\Infrastructure\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        Route::group([
            'middleware' => 'api',
            'prefix' => 'api',
            'namespace' => 'Presentation\Http\Controllers',
        ], function () {
            $this->loadRoutesFrom(__DIR__.'/../../Presentation/Routes/api.php');
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
