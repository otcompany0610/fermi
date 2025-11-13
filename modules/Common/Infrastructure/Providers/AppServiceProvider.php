<?php

namespace Modules\Common\Infrastructure\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        Route::group([
            'middleware' => 'api',
            'prefix' => 'api',
            'namespace' => 'Modules\Common\Presentation\Http\Controllers\Api',
        ], function () {
            $this->loadRoutesFrom(__DIR__ . '/../../Presentation/Routes/api.php');
        });

        Route::group([
            'middleware' => 'web',
            'namespace' => 'Modules\Common\Presentation\Http\Controllers',
        ], function () {
            $this->loadRoutesFrom(__DIR__ . '/../../Presentation/Routes/web.php');
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../Persistence/Migrations');
    }
}
