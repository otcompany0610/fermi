<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/company');
});

Route::middleware([Filament\Http\Middleware\Authenticate::class])
    ->prefix('company/{tenant}')
    ->name('filament.company.resources.')
    ->group(function () {
        Route::get('invoices/{id}/download', [\App\Http\Controllers\InvoiceController::class, 'download'])->name('invoices.download');
        Route::get('xmls/{id}/download', [\App\Http\Controllers\XmlController::class, 'download'])->name('xmls.download');
    });

Route::group([
    'as' => 'passport.',
    'prefix' => config('passport.path', 'oauth'),
    'namespace' => '\Laravel\Passport\Http\Controllers',
], function () {
    Route::post('/token', [
        'uses' => 'AccessTokenController@issueToken',
        'as' => 'token',
        'middleware' => 'throttle:1,100',
    ]);
});
