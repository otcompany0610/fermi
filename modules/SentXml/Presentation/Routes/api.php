<?php

use App\Http\Middleware\EnsureTenantIsValid;
use App\Http\Middleware\EnsureWhitelist;
use Illuminate\Support\Facades\Route;
use Laravel\Passport\Http\Middleware\EnsureClientIsResourceOwner;
use Modules\SentXml\Presentation\Http\Controllers\SendXMLController;

Route::middleware([
    EnsureTenantIsValid::class,
    EnsureClientIsResourceOwner::class,
    EnsureWhitelist::class,
])
    ->prefix('company/{tenant}')
    ->group(function () {
        //        Route::post('invoices', SendXMLController::class)->middleware('throttle:100,1');
    });
