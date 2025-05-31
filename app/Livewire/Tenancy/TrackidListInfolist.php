<?php

namespace App\Livewire\Tenancy;

use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Concerns\InteractsWithInfolists;
use Filament\Infolists\Contracts\HasInfolists;
use Filament\Infolists\Infolist;
use JetBrains\PhpStorm\NoReturn;
use Livewire\Attributes\On;
use Livewire\Component;

class TrackidListInfolist extends Component implements HasForms, HasInfolists
{
    use InteractsWithForms;
    use InteractsWithInfolists;

    protected array $list = [];

    #[NoReturn] #[On('trackid-list-fill')]
    public function fillList(array $list): void
    {
        $this->list = $list;
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->state([
                'list' => $this->list,
            ])
            ->schema([
                Section::make()
                    ->schema([
                        RepeatableEntry::make('list')
                            ->hiddenLabel()
                            ->schema([
                                TextEntry::make('trackId')
                                    ->copyable(),
                                TextEntry::make('estado'),
                                TextEntry::make('fechaRecepcion'),

                            ])
                            ->columns(3),
                    ]),
            ]);
    }

    public function render()
    {
        return view('livewire.tenancy.trackid-list-infolist');
    }
}
