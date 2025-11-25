<?php

namespace Modules\Xml\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Xml\Application\Contracts\SimpleXmlInterface;
use Modules\Xml\Application\Services\SimpleXmlService;

class ContractServiceProvider extends ServiceProvider
{
    protected array $contracts = [
        SimpleXmlInterface::class => SimpleXmlService::class,
    ];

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
