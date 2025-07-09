<?php

namespace App\DTOs;

use App\Enums\InvoiceLineType;
use App\Enums\InvoiceType;
use App\Enums\RetentionType;
use App\Enums\TaxType;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;

class ImporterDataToInvoiceLine
{
    /**
     * Transform invoice data into a line item
     *
     * @param  array  $data  Raw invoice data
     * @param  InvoiceType  $type  Invoice type
     * @return array Transformed line item
     */
    public static function convert(array $data, InvoiceType $type): array
    {
        // Validate input data
        self::validateInputData($data);

        // Initialize line with basic details
        $line = self::initializeBasicLine($data);

        // Process tax type based on invoice type
        $line = self::processTaxType($line, $data, $type);

        // Process retention if applicable
        $line = self::processRetention($line, $data);

        return $line;
    }

    /**
     * Validate input data before transformation
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    private static function validateInputData(array $data): void
    {
        Validator::make($data, [
            'reference' => 'required|string',
            'total_amount_taxed' => 'required|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'total_taxes' => 'nullable|numeric|min:0',
            'total_isr_retained' => 'nullable|numeric|min:0',
        ])->validate();
    }

    /**
     * Initialize basic line item structure
     */
    private static function initializeBasicLine(array $data): array
    {
        return [
            'type' => InvoiceLineType::service,
            'retention_type' => null,
            'quantity' => 1,
            'name' => Arr::get($data, 'reference'),
            'unit_price' => Arr::get($data, 'total_amount_taxed'),
            'amount_taxed' => Arr::get($data, 'total_amount_taxed'),
            'amount' => Arr::get($data, 'total_amount'),
            'taxes' => Arr::get($data, 'total_taxes', 0),
            'tax_type' => TaxType::itbis18,
        ];
    }

    /**
     * Determine and set the appropriate tax type
     */
    private static function processTaxType(array $line, array $data, InvoiceType $type): array
    {
        // Default tax type logic
        if (empty(Arr::get($data, 'total_taxes')) || Arr::get($data, 'total_taxes') === 0 || Arr::get($data, 'total_taxes') === '0.00') {
            $line['tax_type'] = TaxType::itbis0;
        }

        // Special tax type conditions
        $specialTaxTypeMap = [
            InvoiceType::minorExpense->value => TaxType::exempt,
            InvoiceType::specialRegime->value => TaxType::exempt,
            InvoiceType::electronicForeignPayments->value => TaxType::exempt,
            InvoiceType::electronicExports->value => TaxType::itbis0,
        ];

        $line['tax_type'] = $specialTaxTypeMap[$type->value] ?? $line['tax_type'];

        return $line;
    }

    /**
     * Process retention details if applicable
     */
    private static function processRetention(array $line, array $data): array
    {
        $isrRetained = Arr::get($data, 'total_isr_retained');

        if (! empty($isrRetained)) {
            $line['retention_type'] = RetentionType::retention->value;
            $line['itbis_amount_retained'] = Arr::get($data, 'total_taxes', 0);
            $line['isr_amount_retained'] = $isrRetained;
            $line['amount'] += $line['itbis_amount_retained'] + $line['isr_amount_retained'];
        }

        return $line;
    }
}
