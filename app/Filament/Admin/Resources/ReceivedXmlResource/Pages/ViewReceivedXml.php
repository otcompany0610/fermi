<?php

namespace App\Filament\Admin\Resources\ReceivedXmlResource\Pages;

use App\Filament\Admin\Resources\ReceivedXmlResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewReceivedXml extends ViewRecord
{
    protected static string $resource = ReceivedXmlResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
