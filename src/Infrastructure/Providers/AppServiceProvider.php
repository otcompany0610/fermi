<?php

namespace Infrastructure\Providers;

use Domain\Repositories\DgiiInvoiceRepositoryInterface;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Infrastructure\Persistence\Repositories\DgiiInvoiceRepository;

class AppServiceProvider extends ServiceProvider
{
    protected array $repositories = [
        DgiiInvoiceRepositoryInterface::class => DgiiInvoiceRepository::class,
    ];

    /**
     * Register services.
     */
    public function register(): void
    {
        foreach ($this->repositories as $interface => $repository) {
            $this->app->singleton($interface, $repository);
        }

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
        $this->loadMigrationsFrom(__DIR__.'/../Persistence/Migrations');

        $this->loadViewsFrom(__DIR__.'/../../Presentation/Views', 'dgii');

        $this->mergeConfigFrom(__DIR__.'/../Config/dgii.php', 'dgii');
    }
}
