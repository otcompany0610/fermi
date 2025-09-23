<?php

namespace App\Filament\Resources\InvoiceResource\Pages;

use App\Filament\Imports\InvoiceImporter;
use App\Filament\Resources\InvoiceResource;
use Filament\Actions;
use Filament\Facades\Filament;
use Filament\Resources\Pages\ListRecords;

class ListInvoices extends ListRecords
{
    protected static string $resource = InvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
            Actions\ImportAction::make('import_invoices')
                ->importer(InvoiceImporter::class)
                ->label(__('Import :name', ['name' => __('Invoices')]))
                ->modalWidth('6xl')
                ->closeModalByClickingAway(false)
                ->modalHeading(__('Import :name', ['name' => __('Invoices')]))
                ->options([
                    'user_id' => auth()->id(),
                    'company_id' => Filament::getTenant()->id,
                ]),
        ];
    }
}
