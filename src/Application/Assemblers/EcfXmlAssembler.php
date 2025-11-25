<?php

namespace Application\Assemblers;

use Application\DTOs\InvoiceDTO;
use Application\DTOs\SenderDTO;
use Domain\Enums\InvoiceTypeEnum;
use Infrastructure\Adapters\DgiiRuleAdapter;
use Modules\Xml\Infrastructure\Adapters\SimpleXmlAdapter;

class EcfXmlAssembler
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected SimpleXmlAdapter $simpleXmlAdapter,
        protected DgiiRuleAdapter $dgiiRuleAdapter,
    ) {
        //
    }

    /**
     * @throws \Throwable
     */
    public function fromInvoiceDTO(InvoiceDTO $invoice, SenderDTO $sender): string
    {
        $type = $this->dgiiRuleAdapter->getType($invoice->sequenceNumber);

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
                'TipoeCF' => $type,
                'eNCF' => $invoice->sequenceNumber,
                'FechaVencimientoSecuencia' => $invoice->sequenceDueDate,
                'TipoIngresos' => '01',
                'TipoPago' => $invoice->paymentType,
            ],
        ];

        if ($type == InvoiceTypeEnum::CREDIT_NOTE->value) {
            $mod_date = $invoice->modifiedDateRelease;
            $date_release = $invoice->dateRelease;
            $mod_timestamp = strtotime($mod_date);
            $date_timestamp = strtotime($date_release);
            $diff_seconds = $mod_timestamp - $date_timestamp;
            $diff_days = abs($diff_seconds) / (60 * 60 * 24);
            $data['IdDoc']['IndicadorNotaCredito'] = $diff_days > 30 ? 1 : 0;
        }

        if ($totalAmountTaxed1 != 0 || $totalAmountTaxed2 != 0 || $totalAmountTaxed3 != 0) {
            $data['IdDoc']['IndicadorMontoGravado'] = '0';
        }
        if (! empty($invoice->payment_deadline)) {
            $data['IdDoc']['FechaLimitePago'] = date('d-m-Y', strtotime($invoice->payment_deadline));
        }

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

        if ($totalTaxes1 != 0) {
            $data['Totales']['ITBIS1'] = 18;
        }
        if ($totalTaxes2 != 0) {
            $data['Totales']['ITBIS2'] = 16;
        }
        if ($totalAmountTaxed3 != 0) {
            $data['Totales']['ITBIS3'] = 0;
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

        if (isset($invoice->totalItbisRetained)) {
            $data['Totales']['TotalITBISRetenido'] = number_format($invoice->totalItbisRetained, 2, '.', '');
        }
        if (isset($invoice->totalIsrRetained)) {
            $data['Totales']['TotalISRRetencion'] = number_format($invoice->totalIsrRetained, 2, '.', '');
        }

        $data['DetallesItems'] = [];
        $key = 0;

        foreach ($invoice->lines as $line) {
            $key++;
            $item = [
                'NumeroLinea' => $key,
                'IndicadorFacturacion' => $line->taxType,
                'NombreItem' => $line->name,
                'IndicadorBienoServicio' => $line->type,
                'CantidadItem' => $line->quantity,
                'PrecioUnitarioItem' => $line->unitPrice,
                'MontoItem' => $line->amount,
            ];

            if (! empty($line->retentionType)) {
                $item['Retencion'] = [
                    'IndicadorAgenteRetencionoPercepcion' => $line->retentionType,
                    'MontoITBISRetenido' => $line->itbisAmountRetained,
                    'MontoISRRetenido' => $line->isrAmountRetained,
                ];
            }

            if ($line->discountsTable->isNotEmpty()) {
                $item['DescuentoMonto'] = $line->totalDiscounts;
                $item['TablaSubDescuento'] = [];
                foreach ($line->discountsTable as $discount) {
                    $item['TablaSubDescuento'][] = [
                        'TipoSubDescuento' => '$',
                        'MontoSubDescuento' => $discount->amount,
                    ];
                }
            }

            if ($line->surchargesTable->isNotEmpty()) {
                $item['RecargoMonto'] = $line->total_surcharges;
                $item['TablaSubRecargo'] = [];
                foreach ($line->surchargesTable as $surcharge) {
                    $item['TablaSubRecargo'][] = [
                        'TipoSubRecargo' => '$',
                        'MontoSubRecargo' => $surcharge->amount,
                    ];
                }
            }
            $data['DetallesItems'][] = $item;
        }
        if (! empty($invoice->modificationCode)) {
            $data['InformacionReferencia'] = [
                'NCFModificado' => $invoice->modifiedSequenceNumber,
                'FechaNCFModificado' => $invoice->modifiedDateRelease,
                'CodigoModificacion' => $invoice->modificationCode,
            ];
        }

        return match ($type) {
            31 => view('dgii::ecf.ecf_31', $data)->render(),
            32 => view('dgii::ecf.ecf_32', $data)->render(),
            33 => view('dgii::ecf.ecf_33', $data)->render(),
            34 => view('dgii::ecf.ecf_34', $data)->render(),
            41 => view('dgii::ecf.ecf_41', $data)->render(),
            43 => view('dgii::ecf.ecf_43', $data)->render(),
            44 => view('dgii::ecf.ecf_44', $data)->render(),
            45 => view('dgii::ecf.ecf_45', $data)->render(),
            46 => view('dgii::ecf.ecf_46', $data)->render(),
            47 => view('dgii::ecf.ecf_47', $data)->render(),
        };
    }
}
