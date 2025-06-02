<?php

use Filament\Http\Middleware\Authenticate;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/company');
});

Route::middleware([Filament\Http\Middleware\Authenticate::class])
    ->prefix('company/{tenant}')
    ->name('company.')
    ->group(function () {
        Route::get('xmls/{id}/download', [\App\Http\Controllers\XmlController::class, 'download'])->name('xmls.download');
        Route::get('xmls/{id}/download-source', [\App\Http\Controllers\XmlController::class, 'downloadSource'])->name('xmls.download-source');
    });
