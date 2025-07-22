<?php

namespace App\Filament\Imports;

use App\Enums\InvoiceLineType;
use App\Enums\InvoiceType;
use App\Enums\PaymentType;
use App\Enums\TaxType;
use App\Enums\XmlType;
use App\Models\Invoice;
use App\Models\Xml;
use App\Services\SaveMinorExpenseXmlService;
use App\Services\XmlContentService;
use Carbon\Carbon;
use DGII\API\Env;
use DGII\API\Status;
use Filament\Actions\Imports\Exceptions\RowImportFailedException;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Arr;
use JetBrains\PhpStorm\NoReturn;
use Throwable;

class XmlImporter extends Importer
{
    protected static ?string $model = Xml::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('sequence_number')
                ->exampleHeader(__('Sequence number'))
                ->label(__('Sequence number'))
                ->requiredMapping()
                ->rules(['required', 'string']),

            ImportColumn::make('date_release')
                ->exampleHeader(__('Date'))
                ->label(__('Date'))
                ->requiredMapping()
                ->rules(['required', 'string']),

            ImportColumn::make('sequence_due_date')
                ->exampleHeader(__('Sequence due date'))
                ->label(__('Sequence due date'))
                ->requiredMapping()
                ->rules(['required', 'string']),

            ImportColumn::make('buyer_corporate_name')
                ->exampleHeader(__('Buyer corporate name 2'))
                ->label(__('Buyer corporate name 2'))
                ->rules(['nullable', 'string']),
            ImportColumn::make('buyer_identification')
                ->exampleHeader(__('Buyer identification 2'))
                ->label(__('Buyer identification 2'))
                ->rules(['nullable', 'string']),

            ImportColumn::make('reference')
                ->requiredMapping()
                ->exampleHeader(__('Reference'))
                ->label(__('Reference'))
                ->rules(['required', 'string']),

            ImportColumn::make('total_amount_taxed')
                ->exampleHeader(__('Total amount taxed'))
                ->label(__('Total amount taxed'))
                ->requiredMapping()
                ->rules(['required', 'string']),
            ImportColumn::make('total_taxes')
                ->exampleHeader(__('Total taxes'))
                ->label(__('Total taxes'))
                ->requiredMapping()
                ->rules(['required', 'string']),
            ImportColumn::make('total_amount')
                ->exampleHeader(__('Total amount'))
                ->label(__('Total amount'))
                ->requiredMapping()
                ->rules(['required', 'string']),

            ImportColumn::make('total_isr_retained')
                ->exampleHeader(__('Total selective tax'))
                ->label(__('Total selective tax'))
                ->rules(['nullable', 'string']),
        ];
    }

    public function resolveRecord(): ?Xml
    {
        return new Xml([
            'sequence_number' => $this->data['sequence_number'],
            'company_id' => $this->options['company_id'],
        ]);
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = __('The import has been completed successfully. :rows row(s) imported', ['rows' => number_format($import->successful_rows)]);

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . __(':rows row(s) have failed to import', ['rows' => number_format($failedRowsCount)]);
        }

        return $body;
    }

    protected function beforeFill(): void
    {
        foreach ($this->data as $key => $value) {
            $this->options[$key] = $this->data[$key];
            unset($this->data[$key]);
        }
    }

    /**
     * @throws Throwable
     */
    #[NoReturn]
    protected function beforeCreate(): void
    {
        $this->options['invoice'] = [
            'date_release' => date('d-m-Y', strtotime($this->options['date_release'])),
            'payment_type' => PaymentType::credit->value,
            'payment_deadline' => Carbon::parse($this->options['sequence_due_date'])->addDays(30),
            'sequence_due_date' => date('d-m-Y', strtotime($this->options['sequence_due_date'])),
            'sequence_number' => $this->options['sequence_number'],
            'total_amount' => $this->options['total_amount'],
            'total_amount_taxed' => $this->options['total_amount_taxed'],
            'total_taxes' => $this->options['total_taxes'],
            'buyer_identification' => $this->options['buyer_identification'] ?? null,
            'buyer_corporate_name' => $this->options['buyer_corporate_name'] ?? null,
            'company_id' => $this->options['company_id'],
            'type' => InvoiceType::getTypeFromSequenceNumber($this->options['sequence_number']),
        ];

        $taxType = TaxType::itbis18;

        if (empty($this->options['total_taxes']) || $this->options['total_taxes'] === 0 || $this->options['total_taxes'] === '0.00') {
            $taxType = TaxType::itbis0;
        }

        $specialTaxTypeMap = [
            InvoiceType::minorExpense->value => TaxType::exempt,
            InvoiceType::specialRegime->value => TaxType::exempt,
            InvoiceType::electronicForeignPayments->value => TaxType::exempt,
            InvoiceType::electronicExports->value => TaxType::itbis0,
        ];

        $this->options['invoice']['lines'][] = [
            'amount' => $this->options['total_amount'],
            'amount_taxed' => $this->options['total_amount_taxed'],
            'name' => $this->options['reference'],
            'quantity' => 1,
            'tax_type' => $specialTaxTypeMap[$this->options['invoice']['type']] ?? $taxType,
            'taxes' => $this->options['total_taxes'],
            'type' => InvoiceLineType::service->value,
            'unit_price' => $this->options['total_amount'],
        ];

        try {
            $signedXmlPath = match ($this->options['invoice']['type']) {
                InvoiceType::minorExpense->value => app(SaveMinorExpenseXmlService::class)->execute(
                    $this->record->company,
                    $this->options['invoice']
                ),
            };

            $this->record->signed_xml_path = $signedXmlPath;
            $this->record->security_code = app(XmlContentService::class)->getSecurityCodeFromSignedXML($signedXmlPath);
            $this->record->signature_date = app(XmlContentService::class)->getSignatureDateFromSignedXML($signedXmlPath);
            $this->record->dgii_qr_url = app(XmlContentService::class)->getQrLinkFromSignedXML(
                $this->record->company->dgii_env->value,
                $signedXmlPath
            );
            $this->record->type = XmlType::ecf->value;
        } catch (\Throwable $th) {
            throw new RowImportFailedException($th->getMessage());
        }
    }

    /**
     * @throws RowImportFailedException
     */
    protected function afterCreate(): void
    {
        try {
            $this->record->dgiiResponses()->create([
                'status' => Status::state1,
                'env' => $model->company->dgii_env ?? Env::testecf,
            ]);

            $invoice = Invoice::create($this->options['invoice']);
            $invoice->lines()->createMany($this->options['invoice']['lines']);

            $this->record->update([
                'invoice_id' => $invoice->id,
            ]);
        } catch (\Throwable $th) {
            throw new RowImportFailedException($th->getMessage());
        }
    }
}
