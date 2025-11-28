<?php

namespace App\Filament\Resources;

use App\Enums\Env;
use App\Enums\InvoiceLineType;
use App\Enums\InvoiceType;
use App\Enums\ModificationCode;
use App\Enums\PaymentType;
use App\Enums\Status;
use App\Enums\TaxType;
use App\Filament\Exports\InvoiceExporter;
use App\Filament\Resources\Components\Filters\CreatedAtFilter;
use App\Filament\Resources\InvoiceResource\Pages;
use App\Models\Invoice;
use Filament\Forms;
use Filament\Forms\Form;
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

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make()
                            ->schema([
                                Forms\Components\DatePicker::make('date_release')
                                    ->translateLabel()
                                    ->required(),
                                Forms\Components\TextInput::make('sequence_number')
                                    ->required()
                                    ->translateLabel()
                                    ->maxLength(13),
                                Forms\Components\DatePicker::make('sequence_due_date')
                                    ->translateLabel()
                                    ->required(),
                            ])
                            ->columns(2),

                        Forms\Components\Section::make(__('Buyer'))
                            ->schema([
                                Forms\Components\TextInput::make('buyer_corporate_name')
                                    ->translateLabel()
                                    ->maxLength(150),
                                Forms\Components\TextInput::make('buyer_identification')
                                    ->translateLabel()
                                    ->minLength(9)
                                    ->maxLength(11),
                                Forms\Components\Checkbox::make('buyer_is_foreigner')
                                    ->label(__('Is foreigner'))
                                    ->inline(false),
                            ])
                            ->columns(3),

                        Forms\Components\Section::make(__('Totals'))
                            ->schema([
                                Forms\Components\TextInput::make('total_amount_taxed')
                                    ->required()
                                    ->numeric()
                                    ->translateLabel(),
                                Forms\Components\TextInput::make('total_taxes')
                                    ->required()
                                    ->numeric()
                                    ->translateLabel(),
                                Forms\Components\TextInput::make('total_amount')
                                    ->required()
                                    ->numeric()
                                    ->translateLabel(),

                                Forms\Components\TextInput::make('total_itbis_retained')
                                    ->numeric()
                                    ->translateLabel(),
                                Forms\Components\TextInput::make('total_isr_retained')
                                    ->numeric()
                                    ->translateLabel(),
                            ])
                            ->columns(3),
                    ])
                    ->columnSpan(['lg' => 2]),

                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make()
                            ->schema([
                                Forms\Components\Select::make('payment_type')
                                    ->options(PaymentType::class)
                                    ->translateLabel()
                                    ->required()
                                    ->live(),
                                Forms\Components\DatePicker::make('payment_deadline')
                                    ->translateLabel()
                                    ->required(function (Forms\Get $get) {
                                        return $get('payment_type') == PaymentType::credit->value;
                                    }),
                            ]),

                        Forms\Components\Section::make(__('It affects'))
                            ->schema([
                                Forms\Components\Select::make('modification_code')
                                    ->options(ModificationCode::class)
                                    ->live()
                                    ->translateLabel(),
                                Forms\Components\TextInput::make('modified_sequence_number')
                                    ->translateLabel()
                                    ->maxLength(13)
                                    ->required(function (Forms\Get $get) {
                                        return $get('modification_code') != null;
                                    }),
                                Forms\Components\DatePicker::make('modified_date_release')
                                    ->translateLabel()
                                    ->required(function (Forms\Get $get) {
                                        return $get('modification_code') != null;
                                    }),
                            ]),
                    ])
                    ->columnSpan(['lg' => 1]),

                Forms\Components\Section::make(__('Invoice lines'))
                    ->schema([
                        Forms\Components\Repeater::make('lines')
                            ->relationship()
                            ->schema([
                                Forms\Components\Select::make('type')
                                    ->translateLabel()
                                    ->options(InvoiceLineType::class)
                                    ->required(),
                                Forms\Components\TextInput::make('name')
                                    ->translateLabel()
                                    ->required()
                                    ->maxLength(80),
                                Forms\Components\TextInput::make('quantity')
                                    ->translateLabel()
                                    ->numeric()
                                    ->required()
                                    ->default(1),
                                Forms\Components\TextInput::make('unit_price')
                                    ->translateLabel()
                                    ->numeric()
                                    ->required(),
                                Forms\Components\Select::make('tax_type')
                                    ->translateLabel()
                                    ->options(TaxType::class)
                                    ->required(),
                                Forms\Components\TextInput::make('amount_taxed')
                                    ->translateLabel()
                                    ->numeric()
                                    ->required(),
                                Forms\Components\TextInput::make('taxes')
                                    ->required()
                                    ->translateLabel()
                                    ->numeric(),
                                Forms\Components\TextInput::make('amount')
                                    ->translateLabel()
                                    ->numeric()
                                    ->required(),

                                Forms\Components\Fieldset::make()
                                    ->schema([
                                        Forms\Components\Repeater::make('surcharges_table')
                                            ->label(__('Surcharges'))
                                            ->schema([
                                                Forms\Components\TextInput::make('amount')
                                                    ->translateLabel()
                                                    ->numeric()
                                                    ->required(),
                                            ])
                                            ->grid(3)
                                            ->columnSpanFull()
                                            ->defaultItems(0)
                                            ->required(fn (Forms\Get $get): bool => $get('total_surcharges') != null),
                                    ])
                                    ->columnSpan([
                                        'md' => 4,
                                    ]),
                                Forms\Components\Fieldset::make()
                                    ->schema([
                                        Forms\Components\Repeater::make('discounts_table')
                                            ->label(__('Discounts'))
                                            ->schema([
                                                Forms\Components\TextInput::make('amount')
                                                    ->translateLabel()
                                                    ->numeric()
                                                    ->required(),
                                            ])
                                            ->grid(3)
                                            ->columnSpanFull()
                                            ->defaultItems(0)
                                            ->required(fn (Forms\Get $get): bool => $get('total_discounts') != null),
                                    ])
                                    ->columnSpan([
                                        'md' => 4,
                                    ]),

                                Forms\Components\TextInput::make('total_surcharges')
                                    ->translateLabel()
                                    ->numeric()
                                    ->required(fn (Forms\Get $get): bool => $get('surcharges_table') != null),
                                Forms\Components\TextInput::make('total_discounts')
                                    ->translateLabel()
                                    ->numeric()
                                    ->required(fn (Forms\Get $get): bool => $get('discounts_table') != null),
                                Forms\Components\TextInput::make('itbis_amount_retained')
                                    ->translateLabel()
                                    ->numeric(),
                                Forms\Components\TextInput::make('isr_amount_retained')
                                    ->translateLabel()
                                    ->numeric(),
                            ])
                            ->defaultItems(1)
                            ->label(__('Invoice lines'))
                            ->hiddenLabel()
                            ->columns([
                                'md' => 8,
                            ])
                            ->required(),
                    ]),
            ])
            ->columns(3);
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
                        Status::state5,Status::state6 => 'danger',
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
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\ForceDeleteAction::make(),
                Tables\Actions\RestoreAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\ExportBulkAction::make()
                        ->exporter(InvoiceExporter::class),
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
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

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
