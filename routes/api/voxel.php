<?php

use App\Http\Controllers\InvoiceController;
use App\Http\Middleware\AuthenticateWithBasicAuth;
use App\Http\Middleware\EnsureTenantIsValid;
use App\Http\Middleware\EnsureWhitelist;
use Illuminate\Support\Facades\Route;

Route::middleware([
    EnsureTenantIsValid::class,
    AuthenticateWithBasicAuth::class,
    EnsureWhitelist::class,
])
    ->prefix('company/{tenant}')
    ->group(function () {
        Route::get('invoices/ecf/{sequenceNumber}.json', [InvoiceController::class, 'searchVoxelBySequenceNumber']);
    });
