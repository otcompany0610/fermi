<?php

namespace PlatinumPlace\DgiiXmlSigner\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    protected array $providers = [
        RepositoryServiceProvider::class,
        RouteServiceProvider::class,
        ContractServiceProvider::class,
    ];

    /**
     * Register services.
     */
    public function register(): void
    {
        foreach ($this->providers as $provider) {
            $this->app->register($provider);
        }
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Persistence/Migrations');
        $this->loadViewsFrom(__DIR__.'/../../Presentation/Views', 'dgii-xml-signer');
        $this->mergeConfigFrom(__DIR__.'/../Config/dgii.php', 'dgii-xml-signer');
    }
}
