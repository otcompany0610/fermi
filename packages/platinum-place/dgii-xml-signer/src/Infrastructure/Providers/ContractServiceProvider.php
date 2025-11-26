<?php

namespace PlatinumPlace\DgiiXmlSigner\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\ElectronicBillingApiInterface;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\SignManagerInterface;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\ViewRendererInterface;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\XmlSignerInterface;
use PlatinumPlace\DgiiXmlSigner\Application\Services\RenderXmlService;
use PlatinumPlace\DgiiXmlSigner\Application\Services\SignManagerService;
use PlatinumPlace\DgiiXmlSigner\Domain\Contracts\DgiiXmlRenderInterface;
use PlatinumPlace\DgiiXmlSigner\Infrastructure\Adapters\SignManagerAdapter;
use PlatinumPlace\DgiiXmlSigner\Infrastructure\Adapters\ElectronicBillingApiAdapter;
use PlatinumPlace\DgiiXmlSigner\Infrastructure\Services\BladeViewAdapter;

class ContractServiceProvider extends ServiceProvider
{
    protected array $contracts = [
        XmlSignerInterface::class => SignManagerAdapter::class,
        ViewRendererInterface::class => BladeViewAdapter::class,
        SignManagerInterface::class => SignManagerService::class,
        ElectronicBillingApiInterface::class => ElectronicBillingApiAdapter::class,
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
