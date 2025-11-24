<?php

namespace Modules\Customers\Infrastructure\Persistence\Observers;

use App\Observers\BaseObserver;
use Modules\Customers\Infrastructure\Persistence\Models\CustomerType;

class CustomerTypeObserver extends BaseObserver
{
    /**
     * Handle the CustomerType "created" event.
     */
    public function created(CustomerType $customerType): void
    {
        //
    }

    /**
     * Handle the CustomerType "updated" event.
     */
    public function updated(CustomerType $customerType): void
    {
        //
    }

    /**
     * Handle the CustomerType "deleted" event.
     */
    public function deleted(CustomerType $customerType): void
    {
        //
    }

    /**
     * Handle the CustomerType "restored" event.
     */
    public function restored(CustomerType $customerType): void
    {
        //
    }

    /**
     * Handle the CustomerType "force deleted" event.
     */
    public function forceDeleted(CustomerType $customerType): void
    {
        //
    }
}
