<?php

namespace App\Filament\Resources;

use App\Enums\InvoiceType;
use App\Filament\Exports\InvoiceExporter;
use App\Filament\Resources\Components\Filters\CreatedAtFilter;
use App\Filament\Resources\InvoiceResource\Pages;
use App\Models\Invoice;
use DGII\API\Env;
use DGII\API\Status;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class InvoiceResource extends Resource
{
    protected static ?string $model = Invoice::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $tenantOwnershipRelationshipName = 'company';

    public static function getModelLabel(): string
    {
        return __('Invoice');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Invoices');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->poll()
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d-m-Y H:i:m')
                    ->sortable()
                    ->toggleable()
                    ->translateLabel(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->translateLabel(),
                Tables\Columns\TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->translateLabel(),
                Tables\Columns\TextColumn::make('sequence_number')
                    ->searchable()
                    ->translateLabel(),
                Tables\Columns\TextColumn::make('type')
                    ->label(__('Type')),
                Tables\Columns\TextColumn::make('buyer_corporate_name')
                    ->searchable()
                    ->translateLabel(),
                Tables\Columns\TextColumn::make('buyer_identification')
                    ->searchable()
                    ->translateLabel(),
                Tables\Columns\TextColumn::make('total_amount')
                    ->translateLabel()
                    ->default('0.00'),
                Tables\Columns\TextColumn::make('xml.dgiiResponse.env')
                    ->label(__('DGII services environment'))
                    ->badge()
                    ->color(fn (Env $state): string => match ($state) {
                        Env::testecf => 'success',
                        Env::certecf => 'warning',
                        Env::ecf => 'danger',
                    }),
                Tables\Columns\TextColumn::make('xml.dgiiResponse.status')
                    ->label(__('Last DGII response'))
                    ->badge()
                    ->color(fn (Status $state): string => match ($state) {
                        Status::state1, Status::state2 => 'warning',
                        Status::state3, Status::state4 => 'success',
                        Status::state5 => 'danger',
                    }),
                Tables\Columns\IconColumn::make('xml.dgiiResponse.sequence_consumed')
                    ->label(__('Sequence consumed'))
                    ->boolean(),
            ])
            ->filters([
                CreatedAtFilter::make(),

                Tables\Filters\TrashedFilter::make(),

                SelectFilter::make('type')
                    ->translateLabel()
                    ->options(function () {
                        $options = [];

                        foreach (InvoiceType::cases() as $case) {
                            $options[$case->value] = $case->value.' - '.$case->getLabel();
                        }

                        return $options;
                    }),
            ], layout: FiltersLayout::AboveContentCollapsible)
            ->filtersFormColumns(4)
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\ExportBulkAction::make()
                        ->exporter(InvoiceExporter::class),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInvoices::route('/'),
            'create' => Pages\CreateInvoice::route('/create'),
            'view' => Pages\ViewInvoice::route('/{record}'),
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
