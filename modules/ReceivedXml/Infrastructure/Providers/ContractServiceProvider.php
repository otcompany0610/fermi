<?php

namespace Modules\ReceivedXml\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\ReceivedXml\Application\Contracts\ReceivedXmlInterface;
use Modules\ReceivedXml\Application\Services\ReceivedXmlService;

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
