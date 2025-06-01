<?php

namespace App\Filament\Admin\Resources\UserResource\Pages;

use App\Filament\Admin\Resources\UserResource;
use Filament\Actions;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ViewUser extends ViewRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\Action::make('reset_password')
                ->color('warning')
                ->translateLabel()
                ->form([
                    TextInput::make('password')
                        ->default(Str::random())
                        ->required()
                        ->translateLabel(),
                ])
                ->action(function ($record, array $data) {
                    $record->update(['password' => Hash::make($data['password'])]);

                    Notification::make()
                        ->title(__('Password changed'))
                        ->warning()
                        ->send();
                }),
        ];
    }
}
