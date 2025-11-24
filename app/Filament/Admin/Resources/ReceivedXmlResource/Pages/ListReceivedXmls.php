<?php

namespace App\Filament\Admin\Resources\ReceivedXmlResource\Pages;

use App\Filament\Admin\Resources\ReceivedXmlResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListReceivedXmls extends ListRecords
{
    protected static string $resource = ReceivedXmlResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
