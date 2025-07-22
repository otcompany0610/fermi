<?php

namespace App\Filament\Resources\InvoiceResource\Pages;

use App\Filament\Resources\InvoiceResource;
use App\Http\Controllers\DgiiResponseController;
use App\Services\FilamentService;
use DGII\API\Env;
use DGII\API\Status;
use Filament\Actions;
use Filament\Facades\Filament;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class ViewInvoice extends ViewRecord
{
    protected static string $resource = InvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ActionGroup::make([
                Actions\EditAction::make(),
                Actions\Action::make('download_pdf')
                    ->icon('heroicon-m-arrow-down-on-square')
                    ->label(__('Download :name', ['name' => __('PDF')]))
                    ->url(fn ($record): string => route('filament.company.resources.invoices.download', [
                        'tenant' => $record->company_id,
                        'id' => $record->id,
                    ]))
                    ->openUrlInNewTab(),
                Actions\Action::make('xml')
                    ->icon('heroicon-m-link')
                    ->label(__('Go to page :page', ['page' => __('XML')]))
                    ->visible(fn ($record) => $record?->xml)
                    ->url(fn ($record): string => route('filament.company.resources.xmls.edit', [
                        'tenant' => $record->company_id,
                        'record' => $record->xml,
                    ]))
                    ->visible(fn ($record) => auth()->user()->can('view', $record))
                    ->openUrlInNewTab(),
                Actions\Action::make('view_dgii')
                    ->icon('heroicon-m-paper-clip')
                    ->label(__('View in DGII'))
                    ->url(fn ($record): ?string => $record?->xml->dgii_qr_url)
                    ->openUrlInNewTab(),
                Actions\Action::make('view_dgii2')
                    ->icon('heroicon-m-paper-clip')
                    ->label(__('View in DGII'))
                    ->url(fn ($record): ?string => $record?->dgii_qr_url2)
                    ->openUrlInNewTab(),
                Actions\Action::make('view_dgii')
                    ->label(__('Send DGII'))
                    ->requiresConfirmation()
                    ->icon('heroicon-m-paper-airplane')
                    ->visible(function ($record): bool {
                        return empty($record->xml->dgiiResponse->track_id) &&
                            in_array($record->xml->dgiiResponse->status, Status::pendingStatus());
                    })
                    ->action(function ($record): void {
                        app(FilamentService::class)->showProcessNotification(function () use ($record) {
                            app(DgiiResponseController::class)->sendDgii(Filament::getTenant()->id, $record->xml->dgiiResponse->id);
                        });
                    }),
                Actions\Action::make('validate_dgii')
                    ->label(__('Validate DGII'))
                    ->requiresConfirmation()
                    ->icon('heroicon-m-paper-airplane')
                    ->visible(function ($record): bool {
                        return ! empty($record->xml->dgiiResponse->track_id) &&
                            in_array($record->xml->dgiiResponse->status, Status::pendingStatus());
                    })
                    ->action(function ($record): void {
                        app(FilamentService::class)->showProcessNotification(function () use ($record) {
                            app(DgiiResponseController::class)->validateDgii(Filament::getTenant()->id, $record->xml->dgiiResponse->id);
                        });
                    }),
            ])
                ->label(__('Actions'))
                ->icon('heroicon-m-ellipsis-vertical')
                ->color('primary')
                ->button(),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Group::make()
                    ->schema([
                        Infolists\Components\Section::make()
                            ->schema([
                                Infolists\Components\TextEntry::make('created_at')
                                    ->translateLabel()
                                    ->dateTime(),
                                Infolists\Components\TextEntry::make('date_release')
                                    ->translateLabel()
                                    ->date(),
                                Infolists\Components\TextEntry::make('sequence_number')
                                    ->translateLabel(),
                                Infolists\Components\TextEntry::make('sequence_due_date')
                                    ->translateLabel()
                                    ->date('d-m-Y'),
                            ])
                            ->columns(2),

                        Infolists\Components\Section::make(__('Buyer'))
                            ->schema([
                                Infolists\Components\TextEntry::make('buyer_corporate_name')
                                    ->translateLabel(),
                                Infolists\Components\TextEntry::make('buyer_identification')
                                    ->translateLabel(),
                                Infolists\Components\IconEntry::make('buyer_is_foreigner')
                                    ->label(__('Is foreigner'))
                                    ->boolean(),
                            ])
                            ->columns(3),

                        Infolists\Components\Section::make(__('Totals'))
                            ->schema([
                                Infolists\Components\TextEntry::make('total_amount_taxed')
                                    ->translateLabel(),
                                Infolists\Components\TextEntry::make('total_taxes')
                                    ->translateLabel(),
                                Infolists\Components\TextEntry::make('total_amount')
                                    ->translateLabel(),
                                Infolists\Components\TextEntry::make('total_itbis_retained')
                                    ->translateLabel(),
                                Infolists\Components\TextEntry::make('total_isr_retained')
                                    ->translateLabel(),
                                Infolists\Components\TextEntry::make('total_discounts')
                                    ->translateLabel(),
                                Infolists\Components\TextEntry::make('total_surcharges')
                                    ->translateLabel(),
                            ])
                            ->columns(3),
                    ])
                    ->columnSpan(['lg' => 2]),

                Infolists\Components\Group::make()
                    ->visible(fn ($record) => $record?->xml?->dgiiResponse)
                    ->schema([
                        Infolists\Components\Section::make()
                            ->schema([
                                Infolists\Components\TextEntry::make('xml.dgiiResponse.status')
                                    ->label(__('Last DGII response'))
                                    ->badge()
                                    ->color(fn (Status $state): string => match ($state) {
                                        Status::state1, Status::state2 => 'warning',
                                        Status::state3, Status::state4 => 'success',
                                        Status::state5 => 'danger',
                                    }),
                                Infolists\Components\TextEntry::make('xml.dgiiResponse.env')
                                    ->label(__('DGII services environment'))
                                    ->badge()
                                    ->color(fn (Env $state): string => match ($state) {
                                        Env::testecf => 'success',
                                        Env::certecf => 'warning',
                                        Env::ecf => 'danger',
                                    }),
                                Infolists\Components\IconEntry::make('dgii_sequence_consumed')
                                    ->label(__('Sequence consumed'))
                                    ->boolean(),
                                Infolists\Components\TextEntry::make('dgii_message')
                                    ->label(__('Message'))
                                    ->columnSpanFull(),
                            ])
                            ->columns(2),

                        Infolists\Components\Section::make()
                            ->schema([
                                Infolists\Components\TextEntry::make('payment_type')
                                    ->translateLabel(),
                                Infolists\Components\TextEntry::make('payment_deadline')
                                    ->translateLabel()
                                    ->visible(fn ($record): bool => $record->payment_deadline != null)
                                    ->date(),
                            ])
                            ->columns(2),

                        Infolists\Components\Section::make(__('It affects'))
                            ->visible(fn ($record): bool => $record->modification_code != null)
                            ->schema([
                                Infolists\Components\TextEntry::make('modification_code')
                                    ->translateLabel(),
                                Infolists\Components\TextEntry::make('modified_sequence_number')
                                    ->translateLabel(),
                                Infolists\Components\TextEntry::make('modified_date_release')
                                    ->translateLabel()
                                    ->date(),
                            ]),
                    ])
                    ->columnSpan(['lg' => 1]),

                Infolists\Components\Section::make(__('Invoice lines'))
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('lines')
                            ->schema([
                                Infolists\Components\TextEntry::make('type')
                                    ->translateLabel()
                                    ->columnSpan(['lg' => 1]),
                                Infolists\Components\TextEntry::make('name')
                                    ->translateLabel()
                                    ->columnSpan(['lg' => 2]),
                                Infolists\Components\TextEntry::make('quantity')
                                    ->translateLabel(),
                                Infolists\Components\TextEntry::make('unit_price')
                                    ->translateLabel(),
                                Infolists\Components\TextEntry::make('tax_type')
                                    ->translateLabel(),
                                Infolists\Components\TextEntry::make('amount_taxed')
                                    ->translateLabel(),
                                Infolists\Components\TextEntry::make('taxes')
                                    ->translateLabel(),
                                Infolists\Components\TextEntry::make('amount')
                                    ->translateLabel(),

                                Infolists\Components\TextEntry::make('total_surcharges')
                                    ->translateLabel(),
                                Infolists\Components\TextEntry::make('total_discounts')
                                    ->translateLabel(),
                                Infolists\Components\TextEntry::make('itbis_amount_retained')
                                    ->translateLabel(),
                                Infolists\Components\TextEntry::make('isr_amount_retained')
                                    ->translateLabel(),
                            ])
                            ->hiddenLabel()
                            ->columns([
                                'md' => 9,
                            ]),
                    ]),
            ])
            ->columns(3);
    }
}
