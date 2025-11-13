<?php

use App\Http\Controllers\CertController;
use App\Http\Controllers\InvoiceController;
use App\Http\Middleware\EnsureTenantIsValid;
use App\Http\Middleware\EnsureWhitelist;
use Illuminate\Support\Facades\Route;
use Laravel\Passport\Http\Middleware\EnsureClientIsResourceOwner;

Route::middleware([
    EnsureTenantIsValid::class,
    EnsureClientIsResourceOwner::class,
    EnsureWhitelist::class,
])
    ->prefix('company/{tenant}')
    ->group(function () {
        Route::post('invoices', [InvoiceController::class, 'store'])->middleware('throttle:100,1');
    });
