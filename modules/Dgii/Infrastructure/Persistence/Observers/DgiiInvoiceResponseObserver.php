<?php

namespace Modules\Dgii\Infrastructure\Persistence\Observers;

use App\Observers\BaseObserver;
use Modules\Dgii\Infrastructure\Persistence\Models\DgiiInvoiceResponse;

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
