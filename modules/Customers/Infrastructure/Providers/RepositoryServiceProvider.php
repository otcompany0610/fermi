<?php

namespace Modules\Customers\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Customers\Domain\Repositories\CustomerRepositoryInterface;
use Modules\Customers\Infrastructure\Persistence\Repositories\CustomerRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    protected array $repositories = [
        CustomerRepositoryInterface::class => CustomerRepository::class,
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
