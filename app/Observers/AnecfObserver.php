<?php

namespace App\Observers;

use App\Models\Anecf;

class AnecfObserver extends BaseObserver
{
    /**
     * Handle the Anecf "created" event.
     */
    public function created(Anecf $anecf): void
    {
        //
    }

    /**
     * Handle the Anecf "updated" event.
     */
    public function updated(Anecf $anecf): void
    {
        //
    }

    /**
     * Handle the Anecf "deleted" event.
     */
    public function deleted(Anecf $anecf): void
    {
        //
    }

    /**
     * Handle the Anecf "restored" event.
     */
    public function restored(Anecf $anecf): void
    {
        //
    }

    /**
     * Handle the Anecf "force deleted" event.
     */
    public function forceDeleted(Anecf $anecf): void
    {
        //
    }
}
