<?php

namespace Modules\Common\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Common\Application\Contracts\CacheManagerInterface;
use Modules\Common\Application\Contracts\FileStorageInterface;
use Modules\Common\Application\Contracts\ViewRendererInterface;
use Modules\Common\Infrastructure\Adapters\BladeViewAdapter;
use Modules\Common\Infrastructure\Adapters\CacheAdapter;
use Modules\Common\Infrastructure\Adapters\StorageAdapter;

class ContractServiceProvider extends ServiceProvider
{
    protected array $contracts = [
        ViewRendererInterface::class => BladeViewAdapter::class,
        FileStorageInterface::class => StorageAdapter::class,
        CacheManagerInterface::class => CacheAdapter::class,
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
