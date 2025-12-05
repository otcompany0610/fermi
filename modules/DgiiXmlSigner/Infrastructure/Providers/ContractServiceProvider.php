<?php

namespace Modules\DgiiXmlSigner\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\DgiiXmlSigner\Application\Contracts\DgiiApiInterface;
use Modules\DgiiXmlSigner\Application\Contracts\ElectronicBillingApiInterface;
use Modules\DgiiXmlSigner\Application\Contracts\SignManagerInterface;
use Modules\DgiiXmlSigner\Application\Contracts\XmlSignerInterface;
use Modules\DgiiXmlSigner\Application\Services\DgiiApiService;
use Modules\DgiiXmlSigner\Application\Services\SignManagerService;
use Modules\DgiiXmlSigner\Infrastructure\Adapters\ElectronicBillingApiAdapter;
use Modules\DgiiXmlSigner\Infrastructure\Adapters\SignManagerAdapter;

class ContractServiceProvider extends ServiceProvider
{
    protected array $contracts = [
        XmlSignerInterface::class => SignManagerAdapter::class,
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
