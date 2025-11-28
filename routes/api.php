<?php

use App\Http\Controllers\CertController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\InvoiceController;
use App\Http\Middleware\EnsureTenantIsValid;
use App\Http\Middleware\EnsureWhitelist;
use Illuminate\Support\Facades\Route;
use Laravel\Passport\Http\Middleware\EnsureClientIsResourceOwner;

require_once __DIR__ . '/api/dgii.php';
require_once __DIR__ . '/api/voxel.php';
require_once __DIR__ . '/api/external.php';

Route::middleware(EnsureClientIsResourceOwner::class)->group(function () {
    Route::post('company/{company}/whitelist', [CompanyController::class, 'storeWhitelist']);

    Route::middleware(EnsureWhitelist::class)->group(function () {
        Route::post('company/{company}/certs', [CompanyController::class, 'storeCert']);
        Route::get('company/{company}/certs/check-cert-status', [CompanyController::class, 'checkCertStatus']);
        Route::post('company/{company}/certs/update-cert', [CompanyController::class, 'updateCert']);

//        Route::post('company/{company}/invoices', [CompanyController::class, 'storeInvoice'])->middleware('throttle:100,1');
    });
});
