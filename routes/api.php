<?php

use App\Http\Middleware\EnsureTenantIsValid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Laravel\Passport\Http\Middleware\EnsureClientIsResourceOwner;

Route::middleware('auth:api')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::apiResourceExtended('companies', \App\Http\Controllers\CompanyController::class);
});


Route::middleware(EnsureTenantIsValid::class)
    ->prefix('company/{tenant}')
    ->name('company.')
    ->group(function () {
        Route::middleware([EnsureClientIsResourceOwner::class])->group(function () {
            Route::apiResourceExtended('xmls', \App\Http\Controllers\XmlController::class);
            Route::post('xmls/signer', [\App\Http\Controllers\XmlController::class, 'signer'])->name('xmls.signer');
            Route::post('xmls/test-set', [\App\Http\Controllers\XmlController::class, 'testSet'])->name('xmls.testSet');

            Route::apiResourceExtended('certs', \App\Http\Controllers\CertController::class);
            Route::post('certs/update-cert', [\App\Http\Controllers\CertController::class, 'updateCert'])->name('certs.updateCert');
            Route::get('certs/check-cert-status', [\App\Http\Controllers\CertController::class, 'checkCertStatus'])->name('certs.checkCertStatus');

            Route::get('invoices/sequence-number/{sequenceNumber}', [\App\Http\Controllers\InvoiceController::class, 'searchBySequenceNumber'])
                ->name('invoices.searchBySequenceNumber');
            Route::get('invoices', [\App\Http\Controllers\InvoiceController::class, 'index'])->name('invoices.index');
            Route::get('invoices/{id}', [\App\Http\Controllers\InvoiceController::class, 'show'])->name('invoices.show');
            Route::post('invoices', [\App\Http\Controllers\InvoiceController::class, 'store'])
                ->name('invoices.store')
                ->middleware('throttle:100,1');

            Route::apiResourceExtended('dgii-responses', \App\Http\Controllers\DgiiResponseController::class);
            Route::put('dgii-responses/{id}/send-dgii', [\App\Http\Controllers\DgiiResponseController::class, 'sendDgii'])->name('dgii-responses.sendDgii');
            Route::put('dgii-responses/{id}/validate-dgii', [\App\Http\Controllers\DgiiResponseController::class, 'validateDgii'])->name('dgii-responses.validateDgii');
        });
    });


Route::get('company/{tenant}/fe/autenticacion/api/semilla', [\App\Http\Controllers\CertificationController::class, 'authSeed']);
Route::post('company/{tenant}/fe/autenticacion/api/ValidacionCertificado', [\App\Http\Controllers\CertificationController::class, 'validateAuthSeed']);
Route::post('company/{tenant}/fe/autenticacion/api/validacionCertificado', [\App\Http\Controllers\CertificationController::class, 'validateAuthSeed']);
Route::post('company/{tenant}/fe/autenticacion/api/validacioncertificado', [\App\Http\Controllers\CertificationController::class, 'validateAuthSeed']);
Route::post('company/{tenant}/fe/recepcion/api/ecf', [\App\Http\Controllers\CertificationController::class, 'validateECF']);
Route::post('company/{tenant}/fe/aprobacioncomercial/api/ecf', [\App\Http\Controllers\CertificationController::class, 'validateARECF']);
