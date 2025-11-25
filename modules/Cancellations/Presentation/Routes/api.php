<?php

use App\Http\Middleware\EnsureTenantIsValid;
use App\Http\Middleware\EnsureWhitelist;
use Illuminate\Support\Facades\Route;
use Laravel\Passport\Http\Middleware\EnsureClientIsResourceOwner;
use Modules\Cancellations\Presentation\Http\Controllers\CancelSequenceNumberController;

Route::middleware([
    EnsureTenantIsValid::class,
    EnsureClientIsResourceOwner::class,
    EnsureWhitelist::class,
])
    ->prefix('company/{tenant}')
    ->group(function () {
        Route::post('cancellations', CancelSequenceNumberController::class);
    });
