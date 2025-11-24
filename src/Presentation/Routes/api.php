<?php

use App\Http\Middleware\EnsureTenantIsValid;
use Modules\ReceivedXml\Presentation\Http\Controllers\CreateReceivedXmlController;

// Route::middleware([
//    EnsureTenantIsValid::class,
//    EnsureClientIsResourceOwner::class,
//    EnsureWhitelist::class,
// ])
//    ->prefix('company/{tenant}')
//    ->group(function () {
//        Route::post('invoices', [DgiiInvoiceController::class, 'store'])->middleware('throttle:100,1');
//    });
