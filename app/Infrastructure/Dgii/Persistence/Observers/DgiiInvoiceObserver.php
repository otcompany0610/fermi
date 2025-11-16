<?php

namespace App\Infrastructure\Dgii\Persistence\Observers;

use App\Infrastructure\Dgii\Persistence\Models\DgiiInvoice;
use App\Observers\BaseObserver;

class DgiiInvoiceObserver extends BaseObserver
{
    /**
     * Handle the DgiiInvoice "created" event.
     */
    public function created(DgiiInvoice $dgiiInvoice): void
    {
        //
    }

    /**
     * Handle the DgiiInvoice "updated" event.
     */
    public function updated(DgiiInvoice $dgiiInvoice): void
    {
        //
    }

    /**
     * Handle the DgiiInvoice "deleted" event.
     */
    public function deleted(DgiiInvoice $dgiiInvoice): void
    {
        //
    }

    /**
     * Handle the DgiiInvoice "restored" event.
     */
    public function restored(DgiiInvoice $dgiiInvoice): void
    {
        //
    }

    /**
     * Handle the DgiiInvoice "force deleted" event.
     */
    public function forceDeleted(DgiiInvoice $dgiiInvoice): void
    {
        //
    }
}
