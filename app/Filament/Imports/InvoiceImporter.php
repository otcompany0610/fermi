<?php

namespace App\Filament\Imports;

use App\DTOs\ImporterDataToInvoiceLine;
use App\Enums\PaymentType;
use App\Models\Invoice;
use App\Repositories\InvoiceRepository;
use Carbon\Carbon;
use Filament\Actions\Imports\Exceptions\RowImportFailedException;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;

class InvoiceImporter extends Importer
{
    protected static ?string $model = Invoice::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('sequence_number')
                ->exampleHeader(__('Sequence number'))
                ->label(__('Sequence number'))
                ->requiredMapping()
                ->rules(['required', 'string', 'max:13']),

            ImportColumn::make('date_release')
                ->exampleHeader(__('Date'))
                ->label(__('Date'))
                ->requiredMapping()
                ->rules(['required', 'date']),

            ImportColumn::make('sequence_due_date')
                ->exampleHeader(__('Sequence due date'))
                ->label(__('Sequence due date'))
                ->requiredMapping()
                ->rules(['required', 'date']),

            ImportColumn::make('buyer_corporate_name')
                ->exampleHeader(__('Buyer corporate name 2'))
                ->label(__('Buyer corporate name 2'))
                ->rules(['nullable', 'string', 'max:255']),
            ImportColumn::make('buyer_identification')
                ->exampleHeader(__('Buyer identification 2'))
                ->label(__('Buyer identification 2'))
                ->rules(['nullable', 'string', 'max:255']),

            ImportColumn::make('reference')
                ->requiredMapping()
                ->exampleHeader(__('Reference'))
                ->label(__('Reference'))
                ->rules(['required', 'string', 'max:255']),

            ImportColumn::make('total_amount_taxed')
                ->exampleHeader(__('Total amount taxed'))
                ->label(__('Total amount taxed'))
                ->requiredMapping()
                ->rules(['required', 'numeric']),
            ImportColumn::make('total_taxes')
                ->exampleHeader(__('Total taxes'))
                ->label(__('Total taxes'))
                ->requiredMapping()
                ->rules(['required', 'numeric']),
            ImportColumn::make('total_amount')
                ->exampleHeader(__('Total amount'))
                ->label(__('Total amount'))
                ->requiredMapping()
                ->rules(['required', 'numeric']),

            ImportColumn::make('total_isr_retained')
                ->exampleHeader(__('Total selective tax'))
                ->label(__('Total selective tax'))
                ->rules(['nullable', 'numeric']),

            ImportColumn::make('modification_code')
                ->exampleHeader(__('Modification code'))
                ->label(__('Modification code'))
                ->rules(['nullable', 'integer']),
            ImportColumn::make('modified_sequence_number')
                ->exampleHeader(__('Modified sequence number'))
                ->label(__('Modified sequence number'))
                ->rules(['nullable', 'string', 'max:13']),
            ImportColumn::make('modified_date_release')
                ->exampleHeader(__('Modified date release'))
                ->label(__('Modified date release'))
                ->rules(['nullable', 'date']),
        ];
    }

    public function resolveRecord(): ?Invoice
    {
        return new Invoice([
            'sequence_number' => $this->data['sequence_number'],
            'user_id' => $this->options['user_id'],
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
        if (isset($this->data['reference'])) {
            $unless_columns = [
                'reference',
            ];

            foreach ($unless_columns as $column) {
                $this->options[$column] = $this->data[$column];
                unset($this->data[$column]);
            }
        }
    }

    protected function beforeCreate(): void
    {
        $this->record->date_release = date('d-m-Y', strtotime($this->data['date_release']));
        $this->record->sequence_due_date = date('d-m-Y', strtotime($this->data['sequence_due_date']));

        $this->record->payment_type = PaymentType::credit;
        $this->record->payment_deadline = Carbon::parse($this->record->date_release)->addDays(30);

        if (!empty($this->data['total_isr_retained'])) {
            $this->record->total_itbis_retained = $this->data['total_taxes'];
            $this->record->total_amount += $this->record->total_itbis_retained + $this->data['total_isr_retained'];
        }
    }

    /**
     * @throws \Throwable
     */
    protected function afterCreate(): void
    {
        try {
            $line = ImporterDataToInvoiceLine::convert(array_merge($this->options, $this->data), $this->record->type);
            $this->record->lines()->create($line);

            app(InvoiceRepository::class)->createXmlFromInvoice($this->record);
        } catch (\Throwable $th) {
            throw new RowImportFailedException($th->getMessage());
        }
    }
}
