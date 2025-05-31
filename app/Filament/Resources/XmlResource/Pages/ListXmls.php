<?php

namespace App\Filament\Resources\XmlResource\Pages;

use App\Enums\XmlType;
use App\Filament\Resources\XmlResource;
use App\Imports\TestSetAcecfImport;
use App\Imports\TestSetImport;
use App\Models\Xml;
use App\Repositories\XmlRepository;
use Filament\Actions;
use Filament\Facades\Filament;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\DB;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Maatwebsite\Excel\Facades\Excel;

class ListXmls extends ListRecords
{
    protected static string $resource = XmlResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('signer')
                ->translateLabel()
                ->color('gray')
                ->form([
                    FileUpload::make('xml')
                        ->required()
                        // ->acceptedFileTypes(['application/xml'])//TODO: only XML
                        ->label(__('XML'))
                        ->disk('local')
                        ->directory(function () {
                            return 'xmls/signer';
                        })
                        ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file) {
                            return (string) str($file->getClientOriginalName())->prepend(date('YmdHis').'-');
                        }),
                ])
                ->action(function (array $data): void {// TODO: add try cath filament sweet alert
                    DB::transaction(function () use ($data) {
                        $record = new Xml([
                            'company_id' => Filament::getTenant()->id,
                        ]);

                        app(XmlRepository::class)->signXML(
                            $record,
                            \Storage::get($data['xml']),
                            basename($data['xml'])
                        );

                        $record->save();
                    });

                    Notification::make()
                        ->title(__('Success'))
                        ->success()
                        ->send();
                }),
            Actions\Action::make('test_set')
                ->label(__('Import :name', ['name' => __('Test set')]))
                ->color('gray')
                ->form([
                    FileUpload::make('test_set')
                        ->label(__('Test set'))
                        ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'])
                        ->disk('local')
                        ->directory(function () {
                            return 'test-sets';
                        })
                        ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file) {
                            return (string) str($file->getClientOriginalName())->prepend(date('YmdHis').'-');
                        })
                        ->required(),
                    Select::make('type')
                        ->translateLabel()
                        ->required()
                        ->options(XmlType::class),
                ])
                ->action(function (array $data): void {// TODO: add try cath filament sweet alert
                    $import = match ((int) $data['type']) {
                        XmlType::ecf->value => new TestSetImport(Filament::getTenant()->id)->onlySheets(0),
                        XmlType::acecf->value => new TestSetAcecfImport(Filament::getTenant()->id),
                        default => throw new \RuntimeException(__('Server Error')),
                    };

                    Excel::import($import, $data['test_set']);

                    Notification::make()
                        ->title(__('Success'))
                        ->success()
                        ->send();
                }),
        ];
    }
}
