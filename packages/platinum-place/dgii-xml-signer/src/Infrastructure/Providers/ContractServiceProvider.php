<?php

namespace PlatinumPlace\DgiiXmlSigner\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use PlatinumPlace\DgiiXmlSigner\Application\Services\RenderXmlService;
use PlatinumPlace\DgiiXmlSigner\Domain\Contracts\DgiiXmlRenderInterface;

class ContractServiceProvider extends ServiceProvider
{
    protected array $contracts = [
        DgiiXmlRenderInterface::class => RenderXmlService::class,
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
