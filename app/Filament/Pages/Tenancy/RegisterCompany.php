<?php

namespace App\Filament\Pages\Tenancy;

use App\Models\Company;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Pages\Tenancy\RegisterTenant;

class RegisterCompany extends RegisterTenant
{
    public static function getLabel(): string
    {
        return __('Create :name', ['name' => __('Company')]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->translateLabel()
                    ->required()
                    ->maxLength(150),
                TextInput::make('corporate_name')
                    ->translateLabel()
                    ->required()
                    ->maxLength(150)
                    ->unique(),
                TextInput::make('identification')
                    ->translateLabel()
                    ->required()
                    ->minLength(9)
                    ->maxLength(11)
                    ->unique(),
                TextInput::make('address')
                    ->required()
                    ->translateLabel()
                    ->maxLength(100),
            ]);
    }

    protected function handleRegistration(array $data): Company
    {
        $company = Company::create($data);

        $company->users()->attach(auth()->user());

        return $company;
    }
}
