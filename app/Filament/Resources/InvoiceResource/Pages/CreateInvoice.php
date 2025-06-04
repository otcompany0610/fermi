<?php

namespace App\Filament\Resources\InvoiceResource\Pages;

use App\Filament\Resources\InvoiceResource;
use App\Repositories\InvoiceRepository;
use Filament\Resources\Pages\CreateRecord;
use Throwable;

class CreateInvoice extends CreateRecord
{
    protected static string $resource = InvoiceResource::class;

    /**
     * @throws Throwable
     */
    protected function afterCreate(): void
    {
        app(InvoiceRepository::class)->createXmlFromInvoice($this->record);
    }
}
