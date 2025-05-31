<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InvoiceResource\Pages;
use App\Models\Invoice;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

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

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('company_id')
                    ->relationship('company', 'name')
                    ->required(),
                Forms\Components\TextInput::make('payment_type')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('modification_code')
                    ->maxLength(255),
                Forms\Components\TextInput::make('type')
                    ->required()
                    ->maxLength(255),
                Forms\Components\DatePicker::make('date_release')
                    ->required(),
                Forms\Components\TextInput::make('sequence_number')
                    ->required()
                    ->maxLength(13),
                Forms\Components\TextInput::make('buyer_corporate_name')
                    ->maxLength(255),
                Forms\Components\TextInput::make('buyer_identification')
                    ->maxLength(255),
                Forms\Components\DatePicker::make('sequence_due_date'),
                Forms\Components\DatePicker::make('payment_deadline'),
                Forms\Components\TextInput::make('total_amount_taxed')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('total_taxes')
                    ->numeric(),
                Forms\Components\TextInput::make('total_amount')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('total_itbis_retained')
                    ->numeric(),
                Forms\Components\TextInput::make('total_isr_retained')
                    ->numeric(),
                Forms\Components\TextInput::make('modified_sequence_number')
                    ->maxLength(13),
                Forms\Components\DatePicker::make('modified_date_release'),
                Forms\Components\Toggle::make('buyer_is_foreigner')
                    ->required(),
                Forms\Components\TextInput::make('total_discounts')
                    ->numeric(),
                Forms\Components\TextInput::make('total_surcharges')
                    ->numeric(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('company.name'),
                Tables\Columns\TextColumn::make('payment_type')
                    ->searchable(),
                Tables\Columns\TextColumn::make('modification_code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('type')
                    ->searchable(),
                Tables\Columns\TextColumn::make('date_release')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('sequence_number')
                    ->searchable(),
                Tables\Columns\TextColumn::make('buyer_corporate_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('buyer_identification')
                    ->searchable(),
                Tables\Columns\TextColumn::make('sequence_due_date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('payment_deadline')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_amount_taxed')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_taxes')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_amount')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_itbis_retained')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_isr_retained')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('modified_sequence_number')
                    ->searchable(),
                Tables\Columns\TextColumn::make('modified_date_release')
                    ->date()
                    ->sortable(),
                Tables\Columns\IconColumn::make('buyer_is_foreigner')
                    ->boolean(),
                Tables\Columns\TextColumn::make('total_discounts')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_surcharges')
                    ->numeric()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInvoices::route('/'),
            'create' => Pages\CreateInvoice::route('/create'),
            'view' => Pages\ViewInvoice::route('/{record}'),
            'edit' => Pages\EditInvoice::route('/{record}/edit'),
        ];
    }
}
