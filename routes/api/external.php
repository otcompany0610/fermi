<?php

use App\Http\Controllers\CancelSequenceNumberController;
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
        Route::post('certs/update-cert', [CertController::class, 'updateCert']);
        Route::get('certs/check-cert-status', [CertController::class, 'checkCertStatus']);

        Route::get('invoices', [InvoiceController::class, 'index']);
        Route::post('invoices', [InvoiceController::class, 'store'])
            ->middleware('throttle:100,1');
        Route::get('invoices/{id}', [InvoiceController::class, 'show']);
        Route::get('invoices/sequence-number/{sequenceNumber}', [InvoiceController::class, 'searchBySequenceNumber']);
        Route::post('invoices/import', [InvoiceController::class, 'import']);
        Route::get('invoices/{id}/xml', [InvoiceController::class, 'invoiceXml']);

        Route::post('sequence-numbers/cancel', CancelSequenceNumberController::class);
    });
