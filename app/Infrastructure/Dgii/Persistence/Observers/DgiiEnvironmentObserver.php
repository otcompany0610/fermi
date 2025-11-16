<?php

namespace App\Infrastructure\Dgii\Persistence\Observers;

use App\Infrastructure\Dgii\Persistence\Models\DgiiEnvironment;
use App\Observers\BaseObserver;

class DgiiEnvironmentObserver extends BaseObserver
{
    /**
     * Handle the DgiiEnvironment "created" event.
     */
    public function created(DgiiEnvironment $dgiiEnvironment): void
    {
        //
    }

    /**
     * Handle the DgiiEnvironment "updated" event.
     */
    public function updated(DgiiEnvironment $dgiiEnvironment): void
    {
        //
    }

    /**
     * Handle the DgiiEnvironment "deleted" event.
     */
    public function deleted(DgiiEnvironment $dgiiEnvironment): void
    {
        //
    }

    /**
     * Handle the DgiiEnvironment "restored" event.
     */
    public function restored(DgiiEnvironment $dgiiEnvironment): void
    {
        //
    }

    /**
     * Handle the DgiiEnvironment "force deleted" event.
     */
    public function forceDeleted(DgiiEnvironment $dgiiEnvironment): void
    {
        //
    }
}
