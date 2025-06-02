<?php

namespace App\Livewire\Tenancy;

use App\Services\DGIIAPIService;
use App\Services\FilamentService;
use Filament\Facades\Filament;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Livewire\Component;
use Throwable;

class SearchTrackidForm extends Component implements HasForms
{
    use InteractsWithForms;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make()
                    ->schema([
                        TextInput::make('track_id')
                            ->required(),
                    ]),
            ])
            ->statePath('data');
    }

    /**
     * @throws RequestException
     * @throws Throwable
     * @throws ConnectionException
     */
    public function create(): void
    {
        $trackId = $this->form->getState()['track_id'];

        app(FilamentService::class)->showProcessNotification(function () use ($trackId) {
            $company = Filament::getTenant();

            $response = app(DGIIAPIService::class)->searchByTrackid($company->dgii_env, $company->id, $trackId);

            $this->dispatch('trackid-fill', $response);

            $this->form->fill([]);
        });
    }

    public function render()
    {
        return view('livewire.tenancy.search-trackid-form');
    }
}
