<?php

namespace App\Livewire\Tenancy;

use App\Enums\XmlType;
use App\Imports\TestSetAcecfImport;
use App\Imports\TestSetImport;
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
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

class SearchSequenceNumberForm extends Component implements HasForms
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
                        TextInput::make('sequence_number')
                            ->translateLabel()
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
        $sequenceNumber = $this->form->getState()['sequence_number'];

        app(FilamentService::class)->showProcessNotification(function () use ($sequenceNumber) {
            $company = Filament::getTenant();

            $response = app(DGIIAPIService::class)->searchSequenceNumberInDGII(
                $company->dgii_env,
                $company->id,
                $company->identification,
                $sequenceNumber
            );

            $this->dispatch('trackid-list-fill', $response);
        });

        $this->form->fill([]);
    }

    public function render()
    {
        return view('livewire.tenancy.search-sequence-number-form');
    }
}
