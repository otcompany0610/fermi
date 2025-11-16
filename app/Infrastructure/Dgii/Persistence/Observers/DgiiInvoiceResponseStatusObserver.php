<?php

namespace App\Infrastructure\Dgii\Persistence\Observers;

use App\Infrastructure\Dgii\Persistence\Models\DgiiInvoiceResponseStatus;
use App\Observers\BaseObserver;

class DgiiInvoiceResponseStatusObserver extends BaseObserver
{
    /**
     * Handle the DgiiInvoiceResponseStatus "created" event.
     */
    public function created(DgiiInvoiceResponseStatus $dgiiInvoiceResponseStatus): void
    {
        //
    }

    /**
     * Handle the DgiiInvoiceResponseStatus "updated" event.
     */
    public function updated(DgiiInvoiceResponseStatus $dgiiInvoiceResponseStatus): void
    {
        //
    }

    /**
     * Handle the DgiiInvoiceResponseStatus "deleted" event.
     */
    public function deleted(DgiiInvoiceResponseStatus $dgiiInvoiceResponseStatus): void
    {
        //
    }

    /**
     * Handle the DgiiInvoiceResponseStatus "restored" event.
     */
    public function restored(DgiiInvoiceResponseStatus $dgiiInvoiceResponseStatus): void
    {
        //
    }

    /**
     * Handle the DgiiInvoiceResponseStatus "force deleted" event.
     */
    public function forceDeleted(DgiiInvoiceResponseStatus $dgiiInvoiceResponseStatus): void
    {
        //
    }
}
