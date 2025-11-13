<?php

namespace Modules\Dgii\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../../Presentation/Routes/api.php');
        $this->loadRoutesFrom(__DIR__ . '/../../Presentation/Routes/web.php');

        $this->loadMigrationsFrom(__DIR__ . '/../Persistence/Migrations');

        //$this->mergeConfigFrom(__DIR__ . '/../Config/dgii.php', 'dgii');
    }
}
