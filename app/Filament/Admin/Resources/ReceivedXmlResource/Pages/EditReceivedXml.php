<?php

namespace App\Filament\Admin\Resources\ReceivedXmlResource\Pages;

use App\Filament\Admin\Resources\ReceivedXmlResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditReceivedXml extends EditRecord
{
    protected static string $resource = ReceivedXmlResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
            Actions\ForceDeleteAction::make(),
            Actions\RestoreAction::make(),
        ];
    }
}
