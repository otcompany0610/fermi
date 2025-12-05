<?php

namespace App\Filament\Admin\Resources;

use App\Enums\Env;
use App\Enums\Status;
use App\Enums\XmlType;
use App\Filament\Admin\Resources\XmlResource\Pages;
use App\Filament\Admin\Resources\XmlResource\RelationManagers;
use App\Filament\Resources\Components\Filters\CreatedAtFilter;
use App\Models\Xml;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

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
                Tables\Columns\TextColumn::make('company.corporate_name')
                    ->label('Empresa'),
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
                        Status::state5, Status::state6 => 'danger',
                    }),
                Tables\Columns\IconColumn::make('dgiiResponse.sequence_consumed')
                    ->label(__('Sequence consumed'))
                    ->boolean(),
            ])
            ->filters([
                CreatedAtFilter::make(),

                Tables\Filters\TrashedFilter::make(),

                SelectFilter::make('company_id')
                    ->label('Empresa')
                    ->multiple()
                    ->relationship('company', 'corporate_name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('type')
                    ->translateLabel()
                    ->multiple()
                    ->options(XmlType::class),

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
                        Status::state6->value => Status::state6->value,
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

                TernaryFilter::make('sequence_consumed')
                    ->translateLabel()
                    ->queries(
                        true: fn (Builder $query) => $query->whereHas('dgiiResponses', function ($query) {
                            $query->where('sequence_consumed', true);
                        }),
                        false: fn (Builder $query) => $query->whereHas('dgiiResponses', function ($query) {
                            $query->where('sequence_consumed', false);
                        }),
                        blank: fn (Builder $query) => $query,
                    ),

            ], layout: FiltersLayout::AboveContentCollapsible)
            ->filtersFormColumns(4)
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\ForceDeleteAction::make(),
                Tables\Actions\RestoreAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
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

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
