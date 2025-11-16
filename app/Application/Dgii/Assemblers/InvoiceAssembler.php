<?php

namespace App\Application\Dgii\Assemblers;

use App\Application\Dgii\Collections\DiscountCollection;
use App\Application\Dgii\Collections\InvoiceLineCollection;
use App\Application\Dgii\Collections\SurchargeDTOCollection;
use App\Application\Dgii\DTOs\DiscountDTO;
use App\Application\Dgii\DTOs\InvoiceDTO;
use App\Application\Dgii\DTOs\InvoiceLineDTO;
use App\Application\Dgii\DTOs\SurchargeDTO;
use App\Presentation\Dgii\Http\Requests\Invoice\StoreInvoiceRequest;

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
        $lines = new InvoiceLineCollection();

        foreach ($request->lines as $line) {
            $discounts = new DiscountCollection();

            foreach ($line['discounts_table'] ?? [] as $discount) {
                $discounts->add(
                    new DiscountDTO(
                        $discount['amount'],
                    )
                );
            }

            $surcharges = new SurchargeDTOCollection();

            foreach ($line['surcharges_table'] ?? [] as $surcharge) {
                $surcharges->add(
                    new SurchargeDTO(
                        $surcharge['amount'],
                    )
                );
            }

            $lines->add(
                new InvoiceLineDTO(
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
                    $discounts,
                    $line['total_surcharges'] ?? null,
                    $surcharges,
                )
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

            $lines,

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
