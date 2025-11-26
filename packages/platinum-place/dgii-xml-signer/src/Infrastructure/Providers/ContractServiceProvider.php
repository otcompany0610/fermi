<?php

namespace PlatinumPlace\DgiiXmlSigner\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\SignManagerInterface;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\XmlRendererInterface;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\XmlSignerInterface;
use PlatinumPlace\DgiiXmlSigner\Application\Services\RenderXmlService;
use PlatinumPlace\DgiiXmlSigner\Application\Services\SignManagerService;
use PlatinumPlace\DgiiXmlSigner\Domain\Contracts\DgiiXmlRenderInterface;
use PlatinumPlace\DgiiXmlSigner\Infrastructure\Adapters\SignManagerAdapter;
use PlatinumPlace\DgiiXmlSigner\Infrastructure\Services\BladeXmlRenderer;

class ContractServiceProvider extends ServiceProvider
{
    protected array $contracts = [
        XmlSignerInterface::class => SignManagerAdapter::class,
        XmlRendererInterface::class => BladeXmlRenderer::class,
        SignManagerInterface::class => SignManagerService::class,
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
