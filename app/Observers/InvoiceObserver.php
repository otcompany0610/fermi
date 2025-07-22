<?php

namespace App\Observers;

use App\Enums\InvoiceType;
use App\Models\Invoice;

class InvoiceObserver
{
    public function creating(Invoice $invoice): void
    {
        $this->setInvoiceType($invoice);
    }

    /**
     * Handle the Invoice "created" event.
     */
    public function created(Invoice $invoice): void
    {
        //
    }

    public function updating(Invoice $invoice): void
    {
        $this->setInvoiceType($invoice);
    }

    /**
     * Handle the Invoice "updated" event.
     */
    public function updated(Invoice $invoice): void
    {
        //
    }

    /**
     * Handle the Invoice "deleted" event.
     */
    public function deleted(Invoice $invoice): void
    {
        //
    }

    /**
     * Handle the Invoice "restored" event.
     */
    public function restored(Invoice $invoice): void
    {
        //
    }

    /**
     * Handle the Invoice "force deleted" event.
     */
    public function forceDeleted(Invoice $invoice): void
    {
        //
    }

    private function setInvoiceType(Invoice $invoice): void
    {
        if ($invoice?->type) {
            return;
        }

        $invoice->type = InvoiceType::getTypeFromSequenceNumber($invoice->sequence_number);
    }
}
