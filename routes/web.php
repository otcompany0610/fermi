<?php

use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\XmlController;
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
    ->prefix('company/{tenant}')
    ->name('filament.company.resources.')
    ->group(function () {
        Route::get('invoices/{id}/download', [InvoiceController::class, 'download'])
            ->name('invoices.download');

        Route::get('xmls/{id}/download', [XmlController::class, 'download'])
            ->name('xmls.download');
    });
