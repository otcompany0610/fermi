<?php

use App\Http\Middleware\EnsureTenantIsValid;
use Presentation\Http\Controllers\CreateSenderInvoiceController;

// Route::middleware([
//    EnsureTenantIsValid::class,
//    EnsureClientIsResourceOwner::class,
//    EnsureWhitelist::class,
// ])
//    ->prefix('company/{tenant}')
//    ->group(function () {
//        Route::post('invoices', [DgiiInvoiceController::class, 'store'])->middleware('throttle:100,1');
//    });

// Route::middleware(EnsureTenantIsValid::class)
//    ->prefix('company/{tenant}')
//    ->group(function () {
//        Route::post('fe/recepcion/api/ecf', CreateSenderInvoiceController::class);
//    });
