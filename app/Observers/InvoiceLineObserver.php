<?php

namespace App\Observers;

use App\Enums\RetentionType;
use App\Models\InvoiceLine;

class InvoiceLineObserver
{
    /**
     * Handle the InvoiceLine "creating" event.
     */
    public function creating(InvoiceLine $invoiceLine): void
    {
        $this->setRetentionType($invoiceLine);
    }

    /**
     * Handle the InvoiceLine "created" event.
     */
    public function created(InvoiceLine $invoiceLine): void
    {
        //
    }

    public function updating(InvoiceLine $invoiceLine): void
    {
        $this->setRetentionType($invoiceLine);
    }

    /**
     * Handle the InvoiceLine "deleted" event.
     */
    public function deleted(InvoiceLine $invoiceLine): void
    {
        //
    }

    /**
     * Handle the InvoiceLine "restored" event.
     */
    public function restored(InvoiceLine $invoiceLine): void
    {
        //
    }

    /**
     * Handle the InvoiceLine "force deleted" event.
     */
    public function forceDeleted(InvoiceLine $invoiceLine): void
    {
        //
    }

    private function setRetentionType(InvoiceLine $invoiceLine): void
    {
        if ($invoiceLine?->itbis_amount_retained || $invoiceLine?->isr_amount_retained) {
            $invoiceLine->retention_type = RetentionType::retention;
        }
    }
}
