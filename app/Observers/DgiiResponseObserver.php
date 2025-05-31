<?php

namespace App\Observers;

use App\Jobs\DgiiResponse\SendToDGII;
use App\Models\DgiiResponse;

class DgiiResponseObserver
{
    /**
     * Handle the DgiiResponse "created" event.
     */
    public function created(DgiiResponse $dgiiResponse): void
    {
        if ($dgiiResponse->xml->company->auto_send_dgii) {
            SendToDGII::dispatch($dgiiResponse);
        }
    }

    /**
     * Handle the DgiiResponse "updated" event.
     */
    public function updated(DgiiResponse $dgiiResponse): void
    {
        //
    }

    /**
     * Handle the DgiiResponse "deleted" event.
     */
    public function deleted(DgiiResponse $dgiiResponse): void
    {
        //
    }

    /**
     * Handle the DgiiResponse "restored" event.
     */
    public function restored(DgiiResponse $dgiiResponse): void
    {
        //
    }

    /**
     * Handle the DgiiResponse "force deleted" event.
     */
    public function forceDeleted(DgiiResponse $dgiiResponse): void
    {
        //
    }
}
