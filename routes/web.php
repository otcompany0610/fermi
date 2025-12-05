<?php

use App\Http\Controllers\CompanyController;
use Filament\Http\Middleware\Authenticate;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/company');
});

Route::group([
    'as' => 'passport.',
    'prefix' => config('passport.path', 'oauth'),
    'namespace' => '\Laravel\Passport\Http\Controllers',
], function () {
    Route::post('/token', [
        'uses' => 'AccessTokenController@issueToken',
        'as' => 'token',
        'middleware' => 'throttle:100,1',
    ]);
});

Route::middleware(Authenticate::class)
    ->group(function () {
        Route::get('invoices/{invoice}/download', [CompanyController::class, 'downloadInvoice'])->name('invoices.download');
        Route::get('xmls/{xml}/download', [CompanyController::class, 'downloadXml'])->name('xmls.download');
    });
