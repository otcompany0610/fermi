<?php

use App\Http\Controllers\Cancellations\AnecfController;
use App\Http\Controllers\CertificationController;
use App\Http\Controllers\CompanyController;
use App\Http\Middleware\AuthenticateWithBasicAuth;
use App\Http\Middleware\EnsureWhitelist;
use Illuminate\Support\Facades\Route;
use Laravel\Passport\Http\Middleware\EnsureClientIsResourceOwner;

Route::middleware(EnsureClientIsResourceOwner::class)->group(function () {
    //    Route::post('company/{company}/whitelist', [CompanyController::class, 'storeWhitelist']);

    Route::middleware(EnsureWhitelist::class)->group(function () {
        Route::post('company/{company}/certs', [CompanyController::class, 'storeCert']);
        Route::get('company/{company}/certs/check-cert-status', [CompanyController::class, 'checkCertStatus']);
        Route::post('company/{company}/certs/update-cert', [CompanyController::class, 'updateCert']);

        Route::post('company/{company}/invoices', [CompanyController::class, 'storeInvoice'])->middleware('throttle:100,1');
        Route::get('company/{company}/invoices/{id}', [CompanyController::class, 'showInvoice']);
        Route::get('company/{company}/invoices/sequence-number/{sequenceNumber}', [CompanyController::class, 'searchInvoice']);
        Route::get('company/{company}/invoices/{id}/xml', [CompanyController::class, 'downloadInvoiceXml']);

        /**
         * cancellations
         */
        Route::prefix('company/{company}/cancellations/')->group(function () {
            Route::post('anecf', [AnecfController::class, 'store']);
        });
    });
});

Route::get('company/{company}/invoices/ecf/{sequenceNumber}.json', [CompanyController::class, 'searchInvoiceVoxel'])
    ->middleware(AuthenticateWithBasicAuth::class);

Route::get('company/{company}/fe/autenticacion/api/semilla', [CertificationController::class, 'authSeed']);
Route::post('company/{company}/fe/autenticacion/api/ValidacionCertificado', [CertificationController::class, 'validateAuthSeed']);
Route::post('company/{company}/fe/autenticacion/api/validacionCertificado', [CertificationController::class, 'validateAuthSeed']);
Route::post('company/{company}/fe/autenticacion/api/validacioncertificado', [CertificationController::class, 'validateAuthSeed']);
Route::post('company/{company}/fe/recepcion/api/ecf', [CertificationController::class, 'validateECF']);
Route::post('company/{company}/fe/aprobacioncomercial/api/ecf', [CertificationController::class, 'validateARECF']);
