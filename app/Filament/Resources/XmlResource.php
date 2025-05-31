<?php

namespace App\Filament\Resources;

use App\Filament\Resources\XmlResource\Pages;
use App\Filament\Resources\XmlResource\RelationManagers;
use App\Models\Xml;
use DGII\API\Env;
use DGII\API\Status;
use Filament\Forms\Components\DatePicker;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class XmlResource extends Resource
{
    protected static ?string $model = Xml::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $tenantOwnershipRelationshipName = 'company';

    public static function getModelLabel(): string
    {
        return __('XML');
    }

    public static function getPluralModelLabel(): string
    {
        return __('XML');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->poll()
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->translateLabel(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->translateLabel(),
                Tables\Columns\TextColumn::make('type')
                    ->translateLabel(),
                Tables\Columns\TextColumn::make('security_code')
                    ->searchable()
                    ->translateLabel(),
                Tables\Columns\TextColumn::make('sequence_number')
                    ->searchable()
                    ->translateLabel(),
                Tables\Columns\TextColumn::make('dgiiResponse.env')
                    ->label(__('DGII services environment'))
                    ->badge()
                    ->color(fn (Env $state): string => match ($state) {
                        Env::testecf => 'success',
                        Env::certecf => 'warning',
                        Env::ecf => 'danger',
                    }),
                Tables\Columns\TextColumn::make('dgiiResponse.status')
                    ->label(__('Last DGII response'))
                    ->badge()
                    ->color(fn (Status $state): string => match ($state) {
                        Status::state1, Status::state2 => 'warning',
                        Status::state3, Status::state4 => 'success',
                        Status::state5 => 'danger',
                    }),
            ])
            ->filters([
                Filter::make('created_at')
                    ->form([
                        DatePicker::make('created_from')
                            ->translateLabel(),
                        DatePicker::make('created_until')
                            ->translateLabel(),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'] ?? null,
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'] ?? null,
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    }),

                SelectFilter::make('dgii_env')
                    ->label(__('DGII services environment'))
                    ->options([
                        Env::testecf->value => Env::testecf->value,
                        Env::certecf->value => Env::certecf->value,
                        Env::ecf->value => Env::ecf->value,
                    ])
                    ->modifyQueryUsing(function ($query, $state) {
                        if (empty($state['values'])) {
                            return $query;
                        }

                        return $query->whereHas('dgiiResponse', function ($q) use ($state) {
                            $q->whereIn('env', $state['values']);
                        });
                    })
                    ->searchable()
                    ->preload()
                    ->multiple(),

                SelectFilter::make('dgii_status')
                    ->label(__('Last DGII response'))
                    ->options([
                        Status::state1->value => Status::state1->value,
                        Status::state2->value => Status::state2->value,
                        Status::state3->value => Status::state3->value,
                        Status::state4->value => Status::state4->value,
                        Status::state5->value => Status::state5->value,
                    ])
                    ->modifyQueryUsing(function ($query, $state) {
                        if (empty($state['values'])) {
                            return $query;
                        }

                        return $query->whereHas('dgiiResponse', function ($q) use ($state) {
                            $q->whereIn('status', $state['values']);
                        });
                    })
                    ->searchable()
                    ->preload()
                    ->multiple(),

                TernaryFilter::make('response_status')
                    ->label(__('DGII Response Status'))
                    ->placeholder(__('All'))
                    ->trueLabel(__('With Response'))
                    ->falseLabel(__('Without Response'))
                    ->queries(
                        true: fn ($query) => $query->whereHas('dgiiResponse', function ($q) {
                            $q->whereNotNull('response');
                        }),
                        false: fn ($query) => $query->whereHas('dgiiResponse', function ($q) {
                            $q->whereNull('response');
                        }),
                        blank: fn ($query) => $query,
                    ),
            ], layout: FiltersLayout::AboveContentCollapsible)
            ->filtersFormColumns(4)
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\DgiiResponsesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListXmls::route('/'),
            'edit' => Pages\EditXml::route('/{record}/edit'),
        ];
    }
}
