<?php

namespace App\Observers;

use App\Enums\InvoiceType;
use App\Enums\XmlType;
use App\Jobs\SendToDGII;
use App\Models\Xml;
use App\Repositories\XmlRepository;

class XmlObserver
{
    public function __construct(protected XmlRepository $repository) {}

    /**
     * Handle the Xml "created" event.
     */
    public function created(Xml $xml): void
    {
        if ($xml->type === XmlType::ecf && $xml->invoice->type === InvoiceType::consumeInvoice && $xml->invoice->total_amount >= config('dgii.rules.fc_limit')) {
            $dgiiResponse = $this->repository->createDgiiResponse($xml);
        }

        if ($xml->company->auto_send_dgii) {
            SendToDGII::dispatch($dgiiResponse);
        }
    }

    /**
     * Handle the Xml "updated" event.
     */
    public function updated(Xml $xml): void
    {
        //
    }

    /**
     * Handle the Xml "deleted" event.
     */
    public function deleted(Xml $xml): void
    {
        //
    }

    /**
     * Handle the Xml "restored" event.
     */
    public function restored(Xml $xml): void
    {
        //
    }

    /**
     * Handle the Xml "force deleted" event.
     */
    public function forceDeleted(Xml $xml): void
    {
        //
    }
}
