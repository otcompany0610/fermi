<?php

use App\Http\Middleware\AuthenticateWithBasicAuth;
use App\Http\Middleware\EnsureTenantIsValid;
use App\Http\Middleware\EnsureWhitelist;
use Illuminate\Support\Facades\Route;

Route::middleware(EnsureTenantIsValid::class)->prefix('company/{tenant}')->group(function () {
    Route::middleware([AuthenticateWithBasicAuth::class, EnsureWhitelist::class])->group(function () {
        Route::get('invoices/ecf/{sequenceNumber}.json', [\App\Http\Controllers\InvoiceController::class, 'searchVoxelBySequenceNumber']);
    });
});
