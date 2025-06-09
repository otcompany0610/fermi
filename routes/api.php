<?php

use App\Http\Middleware\EnsureTenantIsValid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Laravel\Passport\Http\Middleware\EnsureClientIsResourceOwner;

Route::middleware(EnsureTenantIsValid::class)->prefix('company/{tenant}')->group(function () {
    Route::middleware(EnsureClientIsResourceOwner::class)->group(function () {
        Route::post('xmls/signer', [\App\Http\Controllers\XmlController::class, 'signer']);
        Route::post('xmls/test-set', [\App\Http\Controllers\XmlController::class, 'testSet']);

        Route::post('certs/update-cert', [\App\Http\Controllers\CertController::class, 'updateCert']);
        Route::get('certs/check-cert-status', [\App\Http\Controllers\CertController::class, 'checkCertStatus']);

        Route::post('invoices', [\App\Http\Controllers\InvoiceController::class, 'store']);
        Route::get('invoices/{id}', [\App\Http\Controllers\InvoiceController::class, 'show']);
        Route::get('invoices/sequence-number/{sequenceNumber}', [\App\Http\Controllers\InvoiceController::class, 'searchBySequenceNumber']);
    });

    Route::get('fe/autenticacion/api/semilla', [\App\Http\Controllers\CertificationController::class, 'authSeed']);
    Route::post('fe/autenticacion/api/ValidacionCertificado', [\App\Http\Controllers\CertificationController::class, 'validateAuthSeed']);
    Route::post('fe/autenticacion/api/validacionCertificado', [\App\Http\Controllers\CertificationController::class, 'validateAuthSeed']);
    Route::post('fe/autenticacion/api/validacioncertificado', [\App\Http\Controllers\CertificationController::class, 'validateAuthSeed']);
    Route::post('fe/recepcion/api/ecf', [\App\Http\Controllers\CertificationController::class, 'validateECF']);
    Route::post('fe/aprobacioncomercial/api/ecf', [\App\Http\Controllers\CertificationController::class, 'validateARECF']);
});
