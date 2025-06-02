<?php

namespace App\Observers;

use App\Enums\XmlType;
use App\Models\Xml;
use App\Repositories\DgiiResponseRepository;

class XmlObserver
{
    public function __construct(protected DgiiResponseRepository $dgiiResponseRepository)
    {
    }

    public function creating(Xml $xml): void
    {
        if (!$xml->type) {
            $xml->type = XmlType::generic;
        }
    }

    /**
     * Handle the Xml "created" event.
     */
    public function created(Xml $xml): void
    {
        if ($xml->type !== XmlType::generic) {
            $this->dgiiResponseRepository->createDgiiResponseFromXml($xml);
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
