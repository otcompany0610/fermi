<?php

namespace Infrastructure\Providers;

use Application\Contracts\ReceivedXmlInterface;
use Application\Services\ReceivedXmlService;
use Illuminate\Support\ServiceProvider;

class ContractServiceProvider extends ServiceProvider
{
    protected array $contracts = [
        ReceivedXmlInterface::class => ReceivedXmlService::class,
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
