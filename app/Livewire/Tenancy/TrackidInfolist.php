<?php

namespace App\Livewire\Tenancy;

use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Concerns\InteractsWithInfolists;
use Filament\Infolists\Contracts\HasInfolists;
use Filament\Infolists\Infolist;
use Illuminate\Support\Arr;
use JetBrains\PhpStorm\NoReturn;
use Livewire\Attributes\On;
use Livewire\Component;

class TrackidInfolist extends Component implements HasForms, HasInfolists
{
    use InteractsWithForms;
    use InteractsWithInfolists;

    protected array $trackid = [];

    #[NoReturn] #[On('trackid-fill')]
    public function fillList(array $trackid): void
    {
        $this->trackid = $trackid;
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->state(array_merge($this->trackid, ['mensajes' => Arr::dot($this->trackid['mensajes'] ?? [])]))
            ->schema([
                Section::make()
                    ->schema([
                        TextEntry::make('trackId'),
                        TextEntry::make('codigo'),
                        TextEntry::make('estado'),
                        TextEntry::make('rnc'),
                        TextEntry::make('encf'),
                        IconEntry::make('secuenciaUtilizada')
                            ->boolean(),
                        TextEntry::make('fechaRecepcion'),
                        KeyValueEntry::make('mensajes')
                            ->columnSpanFull(),
                    ])
                    ->columns(3),
            ]);
    }

    public function render()
    {
        return view('livewire.tenancy.trackid-infolist');
    }
}
