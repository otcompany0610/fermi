<?php

namespace Modules\Dgii\Infrastructure\Persistence\Observers;

use App\Observers\BaseObserver;
use Modules\Dgii\Infrastructure\Persistence\Models\DgiiInvoiceType;

class DgiiInvoiceTypeObserver extends BaseObserver
{
    /**
     * Handle the DgiiInvoiceType "created" event.
     */
    public function created(DgiiInvoiceType $dgiiInvoiceType): void
    {
        //
    }

    /**
     * Handle the DgiiInvoiceType "updated" event.
     */
    public function updated(DgiiInvoiceType $dgiiInvoiceType): void
    {
        //
    }

    /**
     * Handle the DgiiInvoiceType "deleted" event.
     */
    public function deleted(DgiiInvoiceType $dgiiInvoiceType): void
    {
        //
    }

    /**
     * Handle the DgiiInvoiceType "restored" event.
     */
    public function restored(DgiiInvoiceType $dgiiInvoiceType): void
    {
        //
    }

    /**
     * Handle the DgiiInvoiceType "force deleted" event.
     */
    public function forceDeleted(DgiiInvoiceType $dgiiInvoiceType): void
    {
        //
    }
}
