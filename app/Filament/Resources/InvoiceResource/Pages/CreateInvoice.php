<?php

namespace App\Filament\Resources\InvoiceResource\Pages;

use App\Enums\InvoiceLineType;
use App\Enums\InvoiceType;
use App\Enums\ModificationCode;
use App\Enums\PaymentType;
use App\Enums\TaxType;
use App\Enums\XmlType;
use App\Filament\Resources\InvoiceResource;
use App\Models\Invoice;
use App\Services\SaveMinorExpenseXmlService;
use App\Services\XmlContentService;
use Carbon\Carbon;
use DGII\API\Env;
use DGII\API\Status;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateInvoice extends CreateRecord
{
    protected static string $resource = InvoiceResource::class;

    public function form(Form $form): Form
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

    protected function handleRecordCreation(array $data): Model
    {

        dd($data);

        //        $this->options['invoice'] = [
        //            'date_release' => date('d-m-Y', strtotime($this->options['date_release'])),
        //            'payment_type' => PaymentType::credit->value,
        //            'payment_deadline' => Carbon::parse($this->options['sequence_due_date'])->addDays(30),
        //            'sequence_due_date' => date('d-m-Y', strtotime($this->options['sequence_due_date'])),
        //            'sequence_number' => $this->options['sequence_number'],
        //            'total_amount' => $this->options['total_amount'],
        //            'total_amount_taxed' => $this->options['total_amount_taxed'],
        //            'total_taxes' => $this->options['total_taxes'],
        //            'buyer_identification' => $this->options['buyer_identification'] ?? null,
        //            'buyer_corporate_name' => $this->options['buyer_corporate_name'] ?? null,
        //            'company_id' => $this->options['company_id'],
        //            'type' => InvoiceType::getTypeFromSequenceNumber($this->options['sequence_number']),
        //        ];
        //
        //        $taxType = TaxType::itbis18;
        //
        //        if (empty($this->options['total_taxes']) || $this->options['total_taxes'] === 0 || $this->options['total_taxes'] === '0.00') {
        //            $taxType = TaxType::itbis0;
        //        }
        //
        //        $specialTaxTypeMap = [
        //            InvoiceType::minorExpense->value => TaxType::exempt,
        //            InvoiceType::specialRegime->value => TaxType::exempt,
        //            InvoiceType::electronicForeignPayments->value => TaxType::exempt,
        //            InvoiceType::electronicExports->value => TaxType::itbis0,
        //        ];
        //
        //        $this->options['invoice']['lines'][] = [
        //            'amount' => $this->options['total_amount'],
        //            'amount_taxed' => $this->options['total_amount_taxed'],
        //            'name' => $this->options['reference'],
        //            'quantity' => 1,
        //            'tax_type' => $specialTaxTypeMap[$this->options['invoice']['type']] ?? $taxType,
        //            'taxes' => $this->options['total_taxes'],
        //            'type' => InvoiceLineType::service->value,
        //            'unit_price' => $this->options['total_amount'],
        //        ];
        //
        //            $signedXmlPath = match ($this->options['invoice']['type']) {
        //                InvoiceType::minorExpense->value => app(SaveMinorExpenseXmlService::class)->execute(
        //                    $this->record->company,
        //                    $this->options['invoice']
        //                ),
        //            };
        //
        //            $this->record->signed_xml_path = $signedXmlPath;
        //            $this->record->security_code = app(XmlContentService::class)->getSecurityCodeFromSignedXML($signedXmlPath);
        //            $this->record->signature_date = app(XmlContentService::class)->getSignatureDateFromSignedXML($signedXmlPath);
        //            $this->record->dgii_qr_url = app(XmlContentService::class)->getQrLinkFromSignedXML(
        //                $this->record->company->dgii_env->name,
        //                $signedXmlPath
        //            );
        //            $this->record->type = XmlType::ecf->value;
        //
        //
        //            $this->record->dgiiResponses()->create([
        //                'status' => Status::state1,
        //                'env' => $model->company->dgii_env ?? Env::testecf,
        //            ]);
        //
        //            $invoice = Invoice::create($this->options['invoice']);
        //            $invoice->lines()->createMany($this->options['invoice']['lines']);
        //
        //            $this->record->update([
        //                'invoice_id' => $invoice->id,
        //            ]);

        // return static::getModel()::create($data);
    }
}
