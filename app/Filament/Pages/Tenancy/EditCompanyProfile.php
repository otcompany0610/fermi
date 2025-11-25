<?php

namespace App\Filament\Pages\Tenancy;

use DGII\API\Env;
use Filament\Facades\Filament;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Pages\Tenancy\EditTenantProfile;
use Filament\Forms\Components\FileUpload;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class EditCompanyProfile extends EditTenantProfile
{
    public static function getLabel(): string
    {
        return __('Update :name', ['name' => __('Company')]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                FileUpload::make('logo')
                    ->image()
                    ->disk('local')
                    ->directory(function () {
                        return 'companies/' . Filament::getTenant()->id . '/logos';
                    })
                    ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file) {
                        return (string)str($file->getClientOriginalName())->prepend(date('YmdHis') . '-');
                    })
                    ->columnSpanFull(),
                TextInput::make('name')
                    ->translateLabel()
                    ->required()
                    ->maxLength(150),
                TextInput::make('corporate_name')
                    ->translateLabel()
                    ->required()
                    ->maxLength(150)
                    ->unique(ignorable: Filament::getTenant()),
                TextInput::make('identification')
                    ->translateLabel()
                    ->required()
                    ->minLength(9)
                    ->maxLength(11)
                    ->unique(ignorable: Filament::getTenant()),
                TextInput::make('address')
                    ->required()
                    ->translateLabel()
                    ->maxLength(100),
                Fieldset::make(__('DGII services'))
                    ->schema([
                        Select::make('dgii_env')
                            ->options([
                                Env::testecf->value => Env::testecf->value,
                                Env::certecf->value => Env::certecf->value,
                                Env::ecf->value => Env::ecf->value,
                            ])
                            ->label(__('DGII services environment'))
                            ->required(),
                        Checkbox::make('auto_send_dgii')
                            ->inline(false)
                            ->label(__('DGII auto send')),
                    ]),
            ])
            ->columns();
    }
}
