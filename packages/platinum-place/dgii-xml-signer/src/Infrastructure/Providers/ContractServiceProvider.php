<?php

namespace PlatinumPlace\DgiiXmlSigner\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\CacheManagerInterface;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\DgiiApiInterface;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\ElectronicBillingApiInterface;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\FileStorageInterface;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\SignManagerInterface;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\ViewRendererInterface;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\XmlSignerInterface;
use PlatinumPlace\DgiiXmlSigner\Application\Services\DgiiApiService;
use PlatinumPlace\DgiiXmlSigner\Application\Services\SignManagerService;
use PlatinumPlace\DgiiXmlSigner\Infrastructure\Adapters\BladeViewAdapter;
use PlatinumPlace\DgiiXmlSigner\Infrastructure\Adapters\ElectronicBillingApiAdapter;
use PlatinumPlace\DgiiXmlSigner\Infrastructure\Adapters\LaravelCacheAdapter;
use PlatinumPlace\DgiiXmlSigner\Infrastructure\Adapters\LaravelStorageAdapter;
use PlatinumPlace\DgiiXmlSigner\Infrastructure\Adapters\SignManagerAdapter;

class ContractServiceProvider extends ServiceProvider
{
    protected array $contracts = [
        XmlSignerInterface::class => SignManagerAdapter::class,
        ViewRendererInterface::class => BladeViewAdapter::class,
        FileStorageInterface::class => LaravelStorageAdapter::class,
        CacheManagerInterface::class => LaravelCacheAdapter::class,
        SignManagerInterface::class => SignManagerService::class,
        ElectronicBillingApiInterface::class => ElectronicBillingApiAdapter::class,
        DgiiApiInterface::class => DgiiApiService::class,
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
