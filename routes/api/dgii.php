<?php

use App\Http\Controllers\CertificationController;
use App\Http\Middleware\EnsureTenantIsValid;
use Illuminate\Support\Facades\Route;

Route::middleware(EnsureTenantIsValid::class)
    ->prefix('company/{tenant}')
    ->group(function () {
        Route::get('fe/autenticacion/api/semilla', [CertificationController::class, 'authSeed']);
        Route::post('fe/autenticacion/api/ValidacionCertificado', [CertificationController::class, 'validateAuthSeed']);
        Route::post('fe/autenticacion/api/validacionCertificado', [CertificationController::class, 'validateAuthSeed']);
        Route::post('fe/autenticacion/api/validacioncertificado', [CertificationController::class, 'validateAuthSeed']);
        //        Route::post('fe/recepcion/api/ecf', [CertificationController::class, 'validateECF']);
        Route::post('fe/aprobacioncomercial/api/ecf', [CertificationController::class, 'validateARECF']);
    });
