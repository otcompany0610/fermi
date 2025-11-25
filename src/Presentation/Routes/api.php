<?php

use App\Http\Middleware\EnsureTenantIsValid;

// Route::middleware([
//    EnsureTenantIsValid::class,
//    EnsureClientIsResourceOwner::class,
//    EnsureWhitelist::class,
// ])
//    ->prefix('company/{tenant}')
//    ->group(function () {
//        Route::post('invoices', [DgiiInvoiceController::class, 'store'])->middleware('throttle:100,1');
//    });
