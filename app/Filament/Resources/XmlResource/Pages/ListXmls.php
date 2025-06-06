<?php

namespace App\Filament\Resources\XmlResource\Pages;

use App\Enums\XmlType;
use App\Filament\Resources\XmlResource;
use App\Imports\TestSetAcecfImport;
use App\Imports\TestSetImport;
use App\Jobs\DgiiResponse\SendPendingRequestToDGII;
use App\Models\Xml;
use App\Repositories\XmlRepository;
use App\Services\FilamentService;
use Filament\Actions;
use Filament\Facades\Filament;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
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
                        // ->acceptedFileTypes(['application/xml']) TODO: only XML
                        ->label(__('XML'))
                        ->disk('local')
                        ->directory(function () {
                            return 'xmls/signer';
                        })
                        ->getUploadedFileNameForStorageUsing(function (TemporaryUploadedFile $file) {
                            return (string) str($file->getClientOriginalName())->prepend(date('YmdHis').'-');
                        }),
                ])
                ->action(function (array $data): void {
                    app(FilamentService::class)->showProcessNotification(function () use ($data) {
                        $record = new Xml([
                            'company_id' => Filament::getTenant()->id,
                        ]);

                        app(XmlRepository::class)->signXML(
                            $record,
                            xmlContent: \Storage::get($data['xml']),
                            xmlName: basename($data['xml'])
                        );

                        $record->save();
                    });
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
                ->action(function (array $data): void {
                    app(FilamentService::class)->showProcessNotification(function () use ($data) {
                        $import = match ((int) $data['type']) {
                            XmlType::ecf->value => new TestSetImport(Filament::getTenant()->id)->onlySheets(0),
                            XmlType::acecf->value => new TestSetAcecfImport(Filament::getTenant()->id),
                            default => throw new \RuntimeException(__('Server Error')),
                        };

                        Excel::import($import, $data['test_set']);
                    });
                }),

            Actions\Action::make('send_pending')
                ->label(__('Send DGII'))
                ->requiresConfirmation()
                ->action(function () {
                    SendPendingRequestToDGII::dispatch(Filament::getTenant()->id);

                    Notification::make()
                        ->title(__('Service launched'))
                        ->success()
                        ->send();
                }),
        ];
    }
}
