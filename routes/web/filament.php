<?php

use App\Http\Controllers\InvoiceController;
use Filament\Http\Middleware\Authenticate;
use Illuminate\Support\Facades\Route;

Route::middleware(Authenticate::class)
    ->prefix('company/{tenant}')
    ->name('filament.company.resources.')
    ->group(function () {
        Route::get('invoices/{id}/download', [InvoiceController::class, 'download'])->name('invoices.download');
        Route::get('invoices/{id}/download-xml', [InvoiceController::class, 'downloadXml'])->name('invoices.downloadXml');
    });
