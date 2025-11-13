<?php

namespace Modules\Dgii\Infrastructure\Persistence\Observers;

use App\Observers\BaseObserver;
use Modules\Dgii\Infrastructure\Persistence\Models\DgiiInvoiceResponseStatus;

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
