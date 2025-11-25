<?php

use App\Http\Controllers\CertificationController;
use App\Http\Middleware\EnsureTenantIsValid;
use Illuminate\Support\Facades\Route;
use Modules\ReceivedXml\Presentation\Http\Controllers\CreateReceivedXmlController;

//Route::middleware(EnsureTenantIsValid::class)
//    ->prefix('company/{tenant}')
//    ->group(function () {
//        Route::post('fe/recepcion/api/ecf', CreateReceivedXmlController::class);
//    });
