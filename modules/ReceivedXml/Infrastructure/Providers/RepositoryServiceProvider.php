<?php

namespace Modules\ReceivedXml\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\ReceivedXml\Domain\Repositories\ReceivedXmlRepositoryInterface;
use Modules\ReceivedXml\Infrastructure\Persistence\Repositories\ReceivedXmlRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    protected array $repositories = [
        ReceivedXmlRepositoryInterface::class => ReceivedXmlRepository::class,
    ];

    /**
     * Register services.
     */
    public function register(): void
    {
        foreach ($this->repositories as $interface => $repository) {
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
