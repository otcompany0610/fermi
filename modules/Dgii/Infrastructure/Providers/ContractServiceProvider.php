<?php

namespace Modules\Dgii\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Dgii\Application\Contracts\DgiiInterface;
use Modules\Dgii\Application\Services\DgiiService;
use Modules\Xml\Application\Contracts\SimpleXmlInterface;
use Modules\Xml\Application\Services\SimpleXmlService;

class ContractServiceProvider extends ServiceProvider
{
    protected array $contracts = [
        DgiiInterface::class => DgiiService::class,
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
