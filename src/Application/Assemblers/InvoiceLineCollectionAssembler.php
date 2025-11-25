<?php

namespace Application\Assemblers;

use Application\Collections\DiscountCollection;
use Application\Collections\InvoiceLineCollection;
use Application\Collections\SurchargeDTOCollection;
use Application\DTOs\DiscountDTO;
use Application\DTOs\InvoiceLineDTO;
use Application\DTOs\SurchargeDTO;
use Modules\SentXml\Presentation\Http\Requests\StoreInvoiceRequest;
use Modules\Xml\Infrastructure\Adapters\SimpleXmlAdapter;

class InvoiceLineCollectionAssembler
{
    /**
     * Create a new class instance.
     */
    public function __construct(protected SimpleXmlAdapter $simpleXmlAdapter)
    {
        //
    }

    public function fromRequest(StoreInvoiceRequest $request): InvoiceLineCollection
    {
        $lines = new InvoiceLineCollection;

        foreach ($request->lines as $line) {
            $discounts = new DiscountCollection;

            foreach ($line['discounts_table'] ?? [] as $discount) {
                $discounts->add(
                    new DiscountDTO(
                        $discount['amount'],
                    )
                );
            }

            $surcharges = new SurchargeDTOCollection;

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

        return $lines;
    }

    public function fromSignedXml(string $signedXml, SimpleXmlAdapter $simpleXmlAdapter): InvoiceLineCollection
    {
        $lines = new InvoiceLineCollection;

        foreach ($simpleXmlAdapter->getLines() as $line) {
            $discounts = new DiscountCollection;
            $discountTable = $simpleXmlAdapter->getLineDiscountCollection($line);
            if ($discountTable) {
                foreach ($discountTable->SubDescuento as $discount) {
                    $discounts->add(
                        new DiscountDTO(
                            (string) $discount->TipoSubDescuento,
                            (string) $discount->SubDescuentoPorcentaje,
                            (string) $discount->MontoSubDescuento,
                        )
                    );
                }
            }

            $surcharges = new SurchargeDTOCollection;
            $surchargeTable = $simpleXmlAdapter->getLineSurchargeCollection($line);
            if ($surchargeTable) {
                foreach ($surchargeTable->SubDescuento as $surcharge) {
                    $surcharges->add(
                        new SurchargeDTO(
                            (string) $surcharge->TipoSubRecargo,
                            (string) $surcharge->SubRecargoPorcentaje,
                            (string) $surcharge->MontoSubRecargo,
                        )
                    );
                }
            }

            $lines->add(
                new InvoiceLineDTO(
                    $simpleXmlAdapter->getLineName($line),
                    $simpleXmlAdapter->getLineType($line),
                    $simpleXmlAdapter->getLineTaxType($line),
                    $simpleXmlAdapter->getLineUnitPrice($line),
                    $simpleXmlAdapter->getLineAmount($line),
                    $simpleXmlAdapter->getLineQuantity($line),

                    $simpleXmlAdapter->getLineRetentionType($line),
                    $simpleXmlAdapter->getLineItbisAmountRetained($line),
                    $simpleXmlAdapter->getLineIsrAmountRetained($line),

                    $simpleXmlAdapter->getLineTotalDiscount($line),
                    $discounts,

                    $simpleXmlAdapter->getLineTotalSurcharge($line),
                    $surcharges
                )
            );
        }

        return $lines;
    }
}
