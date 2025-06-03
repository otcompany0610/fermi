<?php

namespace App\Filament\Exports;

use App\Models\Invoice;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class InvoiceExporter extends Exporter
{
    protected static ?string $model = Invoice::class;


    public static function getColumns(): array
    {
        return [
            ExportColumn::make('sequence_number')
                ->label(__('Sequence number')),
            ExportColumn::make('modified_sequence_number')
                ->label(__('Modified sequence number')),
            ExportColumn::make('sequence_due_date')
                ->label(__('Sequence due date'))
                ->formatStateUsing(fn (?string $state): ?string => $state ? date('d-m-Y', strtotime($state)) : null),

            ExportColumn::make('date_release')
                ->label(__('Date release'))
                ->formatStateUsing(fn (?string $state): ?string => $state ? date('d-m-Y', strtotime($state)) : null),

            ExportColumn::make('buyer_corporate_name')
                ->label(__('Buyer corporate name')),
            ExportColumn::make('buyer_identification')
                ->label(__('Buyer identification')),

            ExportColumn::make('total_amount_taxed')
                ->label(__('Total amount taxed')),
            ExportColumn::make('total_taxes')
                ->label(__('Total taxes')),
            ExportColumn::make('total_amount')
                ->label(__('Total amount')),

            ExportColumn::make('dgii_status')
                ->label(__('Status')),
            ExportColumn::make('dgii_message')
                ->label(__('Message')),

            ExportColumn::make('security_code')
                ->label(__('Security code')),
            ExportColumn::make('signature_date')
                ->label(__('Signature date'))
                ->formatStateUsing(fn (?string $state): ?string => $state ? date('d-m-Y H:i:s', strtotime($state)) : null),
            ExportColumn::make('dgii_qr_url')
                ->label(__('QR')),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = __('The export has been completed successfully. :rows row(s) exported', ['rows' => number_format($export->successful_rows)]);

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' '.__(':rows row(s) have failed to export', ['rows' => number_format($failedRowsCount)]);
        }

        return $body;
    }
}
