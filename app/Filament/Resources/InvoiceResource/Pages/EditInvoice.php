<?php

namespace App\Filament\Resources\InvoiceResource\Pages;

use App\DTOs\InvoiceArrayMapper;
use App\Filament\Resources\InvoiceResource;
use App\Repositories\InvoiceRepository;
use App\Repositories\XmlRepository;
use App\Services\XmlService;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInvoice extends EditRecord
{
    protected static string $resource = InvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    /**
     * @throws \Throwable
     */
    protected function afterSave(): void
    {
        $xml = $this->record->xml;

        $convertedData = (new InvoiceArrayMapper)->map($this->record);
        $xmlContent = app(XmlService::class)->generateDGIIXML($xml->type, $convertedData);

        app(XmlRepository::class)->signXML($xml, $xmlContent, xmlData: $convertedData);

        $xml->save();
    }
}
