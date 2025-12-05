<?php

namespace App\Filament\Resources\XmlResource\RelationManagers;

use App\Enums\Env;
use App\Enums\Status;
use App\Enums\XmlType;
use App\Jobs\SendInvoiceJob;
use App\Jobs\SendToDGII;
use App\Jobs\ValidateInDGII;
use App\Models\DgiiResponse;
use App\Services\FilamentService;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Support\Enums\ActionSize;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class DgiiResponsesRelationManager extends RelationManager
{
    protected static string $relationship = 'dgiiResponses';

    public static function getModelLabel(): string
    {
        return __('Last DGII response');
    }

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('Last DGII response');
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->poll()
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->translateLabel(),
                Tables\Columns\TextColumn::make('id')
                    ->label('ID'),
                Tables\Columns\TextColumn::make('track_id'),
                Tables\Columns\IconColumn::make('sequence_consumed')
                    ->boolean()
                    ->label(__('Sequence consumed')),
                Tables\Columns\TextColumn::make('date_received')
                    ->translateLabel()
                    ->dateTime(),
                Tables\Columns\TextColumn::make('env')
                    ->label(__('DGII services environment'))
                    ->badge()
                    ->color(fn (Env $state): string => match ($state) {
                        Env::testecf => 'success',
                        Env::certecf => 'warning',
                        Env::ecf => 'danger',
                    }),
                Tables\Columns\TextColumn::make('status')
                    ->label(__('Last DGII response'))
                    ->badge()
                    ->color(fn (Status $state): string => match ($state) {
                        Status::state1, Status::state2 => 'warning',
                        Status::state3, Status::state4 => 'success',
                        Status::state5,Status::state6 => 'danger',
                    }),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->headerActions([
                Tables\Actions\Action::make('create_dgii_response')
                    ->label(__('New send DGII'))
                    ->visible(function (): bool {
                        return $this->ownerRecord->type !== XmlType::generic;
                    })
                    ->requiresConfirmation()
                    ->action(function () {
                        app(FilamentService::class)->showProcessNotification(function () {
                            $dgiiResponse = $this->ownerRecord->dgiiResponse()->create([
                                'status' => Status::state1,
                                'env' => $model->company->dgii_env ?? Env::testecf,
                            ]);

                            if ($this->ownerRecord->company->auto_send_dgii) {
                                SendInvoiceJob::dispatch($dgiiResponse);
                            }
                        });
                    }),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\Action::make('response')
                        ->translateLabel()
                        ->icon('heroicon-m-chat-bubble-left-right')
                        ->visible(function (DgiiResponse $record): bool {
                            return ! empty($record->response);
                        })
                        ->infolist([
                            KeyValueEntry::make('response_view')
                                ->hiddenLabel(),
                        ])
                        ->modalSubmitAction(false)
                        ->modalCancelAction(false),
                    Tables\Actions\Action::make('send_dgii')
                        ->label(__('Send DGII'))
                        ->requiresConfirmation()
                        ->icon('heroicon-m-paper-airplane')
                        ->visible(function (DgiiResponse $record): bool {
                            return empty($record->track_id) &&
                                in_array($record->status, Status::pendingStatus());
                        })
                        ->action(function (DgiiResponse $record): void {
                            app(FilamentService::class)->showProcessNotification(function () use ($record) {
                                SendToDGII::dispatch($record);
                            });
                        }),
                    Tables\Actions\Action::make('validate_dgii')
                        ->label(__('Validate DGII'))
                        ->requiresConfirmation()
                        ->icon('heroicon-m-paper-airplane')
                        ->visible(function (DgiiResponse $record): bool {
                            return ! empty($record->track_id) &&
                                in_array($record->status, Status::pendingStatus());
                        })
                        ->action(function (DgiiResponse $record): void {
                            app(FilamentService::class)->showProcessNotification(function () use ($record) {
                                ValidateInDGII::dispatch($record);
                            });
                        }),
                    Tables\Actions\DeleteAction::make(),
                    Tables\Actions\ForceDeleteAction::make(),
                    Tables\Actions\RestoreAction::make(),
                ])
                    ->label(__('Actions'))
                    ->icon('heroicon-m-ellipsis-vertical')
                    ->color('primary')
                    ->size(ActionSize::Small)
                    ->button(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ]);
    }
}
