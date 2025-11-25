<?php

namespace Modules\ReceivedXml\Infrastructure\Persistence\Observers;

use App\Observers\BaseObserver;
use Modules\ReceivedXml\Infrastructure\Persistence\Models\ReceivedXml;

class ReceivedXmlObserver extends BaseObserver
{
    /**
     * Handle the ReceivedXml "created" event.
     */
    public function created(ReceivedXml $receivedXml): void
    {
        //
    }

    /**
     * Handle the ReceivedXml "updated" event.
     */
    public function updated(ReceivedXml $receivedXml): void
    {
        //
    }

    /**
     * Handle the ReceivedXml "deleted" event.
     */
    public function deleted(ReceivedXml $receivedXml): void
    {
        //
    }

    /**
     * Handle the ReceivedXml "restored" event.
     */
    public function restored(ReceivedXml $receivedXml): void
    {
        //
    }

    /**
     * Handle the ReceivedXml "force deleted" event.
     */
    public function forceDeleted(ReceivedXml $receivedXml): void
    {
        //
    }
}
