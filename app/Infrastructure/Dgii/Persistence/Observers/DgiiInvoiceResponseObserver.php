<?php

namespace App\Infrastructure\Dgii\Persistence\Observers;

use App\Infrastructure\Dgii\Persistence\Models\DgiiInvoiceResponse;
use App\Observers\BaseObserver;

class DgiiInvoiceResponseObserver extends BaseObserver
{
    /**
     * Handle the DgiiInvoiceResponse "created" event.
     */
    public function created(DgiiInvoiceResponse $dgiiInvoiceResponse): void
    {
        //
    }

    /**
     * Handle the DgiiInvoiceResponse "updated" event.
     */
    public function updated(DgiiInvoiceResponse $dgiiInvoiceResponse): void
    {
        //
    }

    /**
     * Handle the DgiiInvoiceResponse "deleted" event.
     */
    public function deleted(DgiiInvoiceResponse $dgiiInvoiceResponse): void
    {
        //
    }

    /**
     * Handle the DgiiInvoiceResponse "restored" event.
     */
    public function restored(DgiiInvoiceResponse $dgiiInvoiceResponse): void
    {
        //
    }

    /**
     * Handle the DgiiInvoiceResponse "force deleted" event.
     */
    public function forceDeleted(DgiiInvoiceResponse $dgiiInvoiceResponse): void
    {
        //
    }
}
