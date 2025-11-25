<?php

namespace Modules\SentXml\Infrastructure\Persistence\Observers;

use App\Observers\BaseObserver;
use Modules\SentXml\Infrastructure\Persistence\Models\SentXmlType;

class SentXmlTypeObserver extends BaseObserver
{
    /**
     * Handle the DgiiEnvironment "created" event.
     */
    public function created(SentXmlType $sentXmlType): void
    {
        //
    }

    /**
     * Handle the SentXmlType "updated" event.
     */
    public function updated(SentXmlType $sentXmlType): void
    {
        //
    }

    /**
     * Handle the SentXmlType "deleted" event.
     */
    public function deleted(SentXmlType $sentXmlType): void
    {
        //
    }

    /**
     * Handle the SentXmlType "restored" event.
     */
    public function restored(SentXmlType $sentXmlType): void
    {
        //
    }

    /**
     * Handle the SentXmlType "force deleted" event.
     */
    public function forceDeleted(SentXmlType $sentXmlType): void
    {
        //
    }
}
