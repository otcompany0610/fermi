<?php

namespace App\Livewire\Tenancy;

use Filament\Facades\Filament;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Concerns\InteractsWithInfolists;
use Filament\Infolists\Contracts\HasInfolists;
use Filament\Infolists\Infolist;
use Livewire\Component;

class Details extends Component implements HasForms, HasInfolists
{
    use InteractsWithForms;
    use InteractsWithInfolists;

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->state([
                'provider' => config('provider'),
                'app' => [
                    'name' => config('app.software_name'),
                    'version' => config('app.app_version'),
                ],
                'company' => Filament::getTenant()->toArray(),
                'url' => parse_url(config('app.url'), PHP_URL_HOST).'/api/company/'.Filament::getTenant()->id,
            ])
            ->schema([
                Section::make(__('Provider'))
                    ->schema([
                        TextEntry::make('provider.name')
                            ->label(__('Name'))
                            ->copyable(),
                        TextEntry::make('provider.identification')
                            ->label(__('Identification'))
                            ->copyable(),
                        TextEntry::make('provider.corporate_name')
                            ->label(__('Corporate name'))
                            ->copyable(),
                    ])
                    ->columns(3),
                Section::make(__('App'))
                    ->schema([
                        TextEntry::make('app.name')
                            ->label(__('Name'))
                            ->copyable(),
                        TextEntry::make('app.version')
                            ->label(__('Version'))
                            ->copyable(),
                    ])
                    ->columns(),
                Section::make(__('Company'))
                    ->schema([
                        TextEntry::make('company.id')
                            ->label(__('ID').' '.__('Company'))
                            ->copyable(),
                        TextEntry::make('company.name')
                            ->label(__('Name'))
                            ->copyable(),
                        TextEntry::make('company.identification')
                            ->label(__('Identification'))
                            ->copyable(),
                        TextEntry::make('company.corporate_name')
                            ->label(__('Corporate name'))
                            ->copyable(),
                    ])
                    ->columns(),
                Section::make('URL Servicios Prueba')
                    ->schema([
                        TextEntry::make('url')
                            ->label('Servicio de Autenticación, Servicio de Recepción y Servicio de Aprobación Comercial')
                            ->copyable(),
                    ])
                    ->columns(),
            ]);
    }

    public function render()
    {
        return view('livewire.tenancy.details');
    }
}
