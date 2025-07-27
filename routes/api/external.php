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
        Route::post('certs/update-cert', [CertController::class, 'updateCert'])->name('certs.updateCert');
        Route::get('certs/check-cert-status', [CertController::class, 'checkCertStatus'])->name('certs.checkCertStatus');

        Route::get('invoices', [InvoiceController::class, 'index'])->name('invoices.index');
        Route::post('invoices', [InvoiceController::class, 'store'])->middleware('throttle:100,1')->name('invoices.store');
        Route::get('invoices/{id}', [InvoiceController::class, 'show'])->name('invoices.show');
        Route::get('invoices/sequence-number/{sequenceNumber}', [InvoiceController::class, 'searchBySequenceNumber'])->name('invoices.searchBySequenceNumber');
    });
