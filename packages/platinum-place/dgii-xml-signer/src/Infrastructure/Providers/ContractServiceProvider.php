<?php

namespace PlatinumPlace\DgiiXmlSigner\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Common\Infrastructure\Adapters\LaravelCacheAdapter;
use Modules\Common\Infrastructure\Adapters\LaravelStorageAdapter;

class ContractServiceProvider extends ServiceProvider
{
    protected array $contracts = [];

    /**
     * Register services.
     */
    public function register(): void
    {
        foreach ($this->contracts as $interface => $repository) {
            $this->app->singleton($interface, $repository);
        }
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
