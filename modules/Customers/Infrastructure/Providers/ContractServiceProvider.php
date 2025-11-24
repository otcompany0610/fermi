<?php

namespace Modules\Customers\Infrastructure\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Customers\Application\Contracts\CustomerInterface;
use Modules\Customers\Application\Services\CustomerService;
use Modules\Customers\Domain\Repositories\CustomerRepositoryInterface;
use Modules\Customers\Infrastructure\Persistence\Repositories\CustomerRepository;

class ContractServiceProvider extends ServiceProvider
{
    protected array $contracts = [
        CustomerInterface::class => CustomerService::class,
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
