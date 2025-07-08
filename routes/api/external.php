<?php

use App\Http\Middleware\AuthenticateWithBasicAuth;
use App\Http\Middleware\EnsureTenantIsValid;
use App\Http\Middleware\EnsureWhitelist;
use Illuminate\Support\Facades\Route;
use Laravel\Passport\Http\Middleware\EnsureClientIsResourceOwner;

Route::middleware(EnsureTenantIsValid::class)->prefix('company/{tenant}')->group(function () {
    Route::middleware([EnsureClientIsResourceOwner::class, EnsureWhitelist::class])->group(function () {
        Route::post('certs/update-cert', [\App\Http\Controllers\CertController::class, 'updateCert']);
        Route::get('certs/check-cert-status', [\App\Http\Controllers\CertController::class, 'checkCertStatus']);

        Route::get('invoices', [\App\Http\Controllers\InvoiceController::class, 'index']);
        Route::post('invoices', [\App\Http\Controllers\InvoiceController::class, 'store']);
        Route::get('invoices/{id}', [\App\Http\Controllers\InvoiceController::class, 'show']);
        Route::get('invoices/sequence-number/{sequenceNumber}', [\App\Http\Controllers\InvoiceController::class, 'searchBySequenceNumber']);
        Route::post('invoices/import', [\App\Http\Controllers\InvoiceController::class, 'import']);
    });
});
