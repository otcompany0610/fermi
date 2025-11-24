<?php

namespace Application\Assemblers;

use Application\DTOs\InvoiceDTO;
use Application\DTOs\SenderDTO;
use Infrastructure\Adapters\DgiiRuleAdapter;

class RfceXmlAssembler
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected DgiiRuleAdapter $dgiiRuleAdapter,
    ) {
        //
    }

    /**
     * @throws \Throwable
     */
    public function fromInvoiceDTO(InvoiceDTO $invoice, SenderDTO $sender, string $securityCode): string
    {
        $totalAmountTaxed1 = $invoice->lines->where('taxType', 1)->sum('unitPrice');
        if ($totalAmountTaxed1 != 0) {
            $totalAmountTaxed1 = number_format($totalAmountTaxed1, 2, '.', '');
        }
        $totalAmountTaxed2 = $invoice->lines->where('taxType', 2)->sum('unitPrice');
        if ($totalAmountTaxed2 != 0) {
            $totalAmountTaxed2 = number_format($totalAmountTaxed2, 2, '.', '');
        }
        $totalAmountTaxed3 = $invoice->lines->where('taxType', 3)->sum('unitPrice');
        if ($totalAmountTaxed3 != 0) {
            $totalAmountTaxed3 = number_format($totalAmountTaxed3, 2, '.', '');
        }

        $totalExempt = $invoice->lines->where('taxType', 4)->sum('unitPrice');
        if ($totalExempt != 0) {
            $totalExempt = number_format($totalExempt, 2, '.', '');
        }

        $totalTaxes1 = $invoice->lines->where('taxType', 1)->sum('taxes');
        if ($totalTaxes1 != 0) {
            $totalTaxes1 = number_format($totalTaxes1, 2, '.', '');
        }
        $totalTaxes2 = $invoice->lines->where('taxType', 2)->sum('taxes');
        if ($totalTaxes2 != 0) {
            $totalTaxes2 = number_format($totalTaxes2, 2, '.', '');
        }

        $data = [
            'IdDoc' => [
                'TipoeCF' => $this->dgiiRuleAdapter->getType($invoice->sequenceNumber),
                'eNCF' => $invoice->sequenceNumber,
                'FechaVencimientoSecuencia' => $invoice->sequenceDueDate,
                'TipoIngresos' => '01',
                'TipoPago' => $invoice->paymentType,
            ],
            'CodigoSeguridadeCF' => $securityCode,
        ];

        $data['Emisor'] = [
            'RNCEmisor' => $sender->identification,
            'RazonSocialEmisor' => $sender->corporateName,
            'DireccionEmisor' => $sender->address,
            'FechaEmision' => $invoice->dateRelease,
        ];

        if ($invoice->buyerIdentification && $invoice->buyerCorporateName) {
            $data['Comprador'] = ['RazonSocialComprador' => $invoice->buyerCorporateName];
            $cleanedIdentification = str_replace(['-', ' '], '', $invoice->buyerIdentification);
            if ($invoice->buyerIsForeigner) {
                $data['Comprador']['IdentificadorExtranjero'] = $invoice->buyerIdentification;
            } else {
                $data['Comprador']['RNCComprador'] = $cleanedIdentification;
            }
        }

        $data['Totales'] = [
            'MontoTotal' => $invoice->totalAmount,
        ];

        if ($totalAmountTaxed1 != 0 || $totalAmountTaxed2 != 0 || $totalAmountTaxed3 != 0) {
            $data['Totales']['MontoGravadoTotal'] = $invoice->totalAmountTaxed;
        }
        if ($totalAmountTaxed1 != 0) {
            $data['Totales']['MontoGravadoI1'] = $totalAmountTaxed1;
        }
        if ($totalAmountTaxed2 != 0) {
            $data['Totales']['MontoGravadoI2'] = $totalAmountTaxed2;
        }
        if ($totalAmountTaxed3 != 0) {
            $data['Totales']['MontoGravadoI3'] = $totalAmountTaxed3;
        }

        if ($totalExempt != 0) {
            $data['Totales']['MontoExento'] = $totalExempt;
        }

        if ($totalTaxes1 != 0 || $totalTaxes2 != 0 || $totalAmountTaxed3 != 0) {
            $data['Totales']['TotalITBIS'] = $invoice->totalTaxes;
        }
        if ($totalTaxes1 != 0) {
            $data['Totales']['TotalITBIS1'] = $totalTaxes1;
        }
        if ($totalTaxes2 != 0) {
            $data['Totales']['TotalITBIS2'] = $totalTaxes2;
        }
        if ($totalAmountTaxed3 != 0) {
            $data['Totales']['TotalITBIS3'] = 0.00;
        }

        return view('dgii::rfce_32', $data)->render();
    }
}
