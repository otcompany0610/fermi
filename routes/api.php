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

    Route::get('fe/autenticacion/api/semilla', [\App\Http\Controllers\CertificationController::class, 'authSeed']);
    Route::post('fe/autenticacion/api/ValidacionCertificado', [\App\Http\Controllers\CertificationController::class, 'validateAuthSeed']);
    Route::post('fe/autenticacion/api/validacionCertificado', [\App\Http\Controllers\CertificationController::class, 'validateAuthSeed']);
    Route::post('fe/autenticacion/api/validacioncertificado', [\App\Http\Controllers\CertificationController::class, 'validateAuthSeed']);
    Route::post('fe/recepcion/api/ecf', [\App\Http\Controllers\CertificationController::class, 'validateECF']);
    Route::post('fe/aprobacioncomercial/api/ecf', [\App\Http\Controllers\CertificationController::class, 'validateARECF']);

    Route::middleware([AuthenticateWithBasicAuth::class, EnsureWhitelist::class])->group(function () {
        Route::get('invoices/ecf/{sequenceNumber}.json', [\App\Http\Controllers\InvoiceController::class, 'searchVoxelBySequenceNumber']);
    });
});
