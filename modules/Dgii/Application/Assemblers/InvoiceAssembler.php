<?php

namespace Modules\Dgii\Application\Assemblers;

use Modules\Dgii\Application\DTOs\DiscountDTO;
use Modules\Dgii\Application\DTOs\InvoiceDTO;
use Modules\Dgii\Application\DTOs\InvoiceLineDTO;
use Modules\Dgii\Application\DTOs\SurchargeDTO;
use Modules\Dgii\Presentation\Http\Requests\Invoice\StoreInvoiceRequest;

class InvoiceAssembler
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function fromRequest(StoreInvoiceRequest $request): InvoiceDTO
    {
        $lines = [];

        foreach ($request->lines as $line) {
            $discounts = [];

            foreach ($line['discounts_table'] ?? [] as $discount) {
                $discounts[] = new DiscountDTO(
                    $discount['amount'],
                );
            }

            $surcharges = [];

            foreach ($line['surcharges_table'] ?? [] as $surcharge) {
                $surcharges[] = new SurchargeDTO(
                    $surcharge['amount'],
                );
            }

            $lines[] = new InvoiceLineDTO(
                $line['name'],
                $line['type'],
                $line['tax_type'],
                $line['unit_price'],
                $line['amount_taxed'],
                $line['taxes'],
                $line['amount'],
                $line['quantity'],

                $line['retention_type'] ?? null,
                $line['itbis_amount_retained'] ?? null,
                $line['isr_amount_retained'] ?? null,

                $line['total_discounts'] ?? null,
                collect($discounts),
                $line['total_surcharges'] ?? null,
                collect($surcharges),
            );
        }

        return new InvoiceDTO(
            $request->sequence_number,
            $request->date_release,
            $request->sequence_due_date,
            $request->payment_type,

            $request->buyer_identification,
            $request->buyer_corporate_name,

            $request->total_amount_taxed,
            $request->total_taxes,
            $request->total_amount,

            collect($lines),

            $request->payment_deadline,

            $request->buyer_is_foreigner,

            $request->total_itbis_retained,
            $request->total_isr_retained,

            $request->total_discounts,
            $request->total_surcharges,

            $request->modified_sequence_number,
            $request->modified_date_release,
            $request->modification_code,
        );
    }
}
