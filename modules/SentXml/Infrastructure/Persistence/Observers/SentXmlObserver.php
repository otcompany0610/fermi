<?php

namespace Modules\SentXml\Infrastructure\Persistence\Observers;

use App\Observers\BaseObserver;
use Modules\SentXml\Infrastructure\Persistence\Models\SentXml;

class SentXmlObserver extends BaseObserver
{
    /**
     * Handle the SentXml "created" event.
     */
    public function created(SentXml $sentXml): void
    {
        //
    }

    /**
     * Handle the SentXml "updated" event.
     */
    public function updated(SentXml $sentXml): void
    {
        //
    }

    /**
     * Handle the SentXml "deleted" event.
     */
    public function deleted(SentXml $sentXml): void
    {
        //
    }

    /**
     * Handle the SentXml "restored" event.
     */
    public function restored(SentXml $sentXml): void
    {
        //
    }

    /**
     * Handle the SentXml "force deleted" event.
     */
    public function forceDeleted(SentXml $sentXml): void
    {
        //
    }
}
