<?php

namespace App\Infrastructure\Dgii\Providers;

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
            'namespace' => 'Modules\Dgii\Presentation\Http\Controllers',
        ], function () {
            $this->loadRoutesFrom(__DIR__ . '/../../../Presentation/Dgii/Routes/api.php');
        });

        Route::group([
            'middleware' => 'web',
            'namespace' => 'Modules\Dgii\Presentation\Http\Controllers',
        ], function () {
            $this->loadRoutesFrom(__DIR__ . '/../../../Presentation/Dgii/Routes/web.php');
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../Persistence/Migrations');

        // $this->mergeConfigFrom(__DIR__ . '/../Config/dgii.php', 'dgii');
    }
}
