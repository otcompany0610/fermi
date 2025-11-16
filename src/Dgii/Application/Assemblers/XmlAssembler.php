<?php

namespace Dgii\Application\Assemblers;

use App\Models\Company;
use Dgii\Application\DTOs\InvoiceDTO;
use Dgii\Domain\Enums\DgiiInvoiceTypeEnum;

class XmlAssembler
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function fromInvoiceDTO(InvoiceDTO $invoice, Company $company): array
    {
        $type = (int) substr($invoice->sequenceNumber, 1, 2);

        $groups = $invoice->lines->groupBy('taxType');

        $totales = [
            'MontoTotal' => $invoice->totalAmount,
        ];

        $hasGravado = false;
        foreach ([1, 2, 3] as $t) {
            if (isset($groups[$t]) && $groups[$t]->sum('unitPrice') > 0) {
                $hasGravado = true;
                break;
            }
        }

        if ($hasGravado) {
            $totales['MontoGravadoTotal'] = $invoice->totalAmountTaxed;
        }

        foreach ($groups as $taxType => $linesGroup) {
            $taxType = (int) $taxType;
            $sumUnitPrice = number_format($linesGroup->sum('unitPrice'), 2, '.', '');
            $sumTaxes = number_format($linesGroup->sum('taxes'), 2, '.', '');

            if ($taxType === 4) {
                if (! empty($sumUnitPrice) && $sumUnitPrice != '0.00') {
                    $totales['MontoExento'] = $sumUnitPrice;
                }

                continue;
            }

            $index = $taxType;
            if (! empty($sumUnitPrice) && $sumUnitPrice != '0.00') {
                $totales["MontoGravadoI{$index}"] = $sumUnitPrice;
            }

            $itbisMap = [
                1 => 18,
                2 => 16,
                3 => 0,
            ];
            $itbisPercent = $itbisMap[$taxType] ?? 0;

            if (! empty($sumTaxes) && $sumTaxes != '0.00') {
                $totales["TotalITBIS{$index}"] = $sumTaxes;
                $totales["ITBIS{$index}"] = $itbisPercent;
            } else {
                if (! empty($sumUnitPrice) && $taxType === 3) {
                    $totales["TotalITBIS{$index}"] = number_format(0, 2, '.', '');
                    $totales["ITBIS{$index}"] = $itbisPercent;
                }
            }
        }

        if (! empty($totales['TotalITBIS1']) || ! empty($totales['TotalITBIS2']) || ! empty($totales['TotalITBIS3'])) {
            $totales['TotalITBIS'] = $invoice->totalTaxes;
        } elseif (! empty($totales['TotalITBIS'])) {
        } else {
            if (($invoice->totalTaxes ?? null) && $hasGravado) {
                $totales['TotalITBIS'] = $invoice->totalTaxes;
            }
        }

        if ($type == DgiiInvoiceTypeEnum::electronicPurchases->value) {
            $totales['TotalITBISRetenido'] = 0;
        }
        if (! empty($invoice->totalItbisRetained)) {
            $totales['TotalITBISRetenido'] = $invoice->totalItbisRetained;
        }
        if (! empty($invoice->totalIsrRetained)) {
            $totales['TotalISRRetencion'] = $invoice->totalIsrRetained;
        }

        $data = [
            'IdDoc' => [
                'TipoeCF' => $type,
                'eNCF' => $invoice->sequenceNumber,
                'FechaVencimientoSecuencia' => $invoice->sequenceDueDate,
                'TipoIngresos' => '01',
                'TipoPago' => $invoice->paymentType,
            ],
            'Emisor' => [
                'RNCEmisor' => $company->identification,
                'RazonSocialEmisor' => $company->corporate_name,
                'DireccionEmisor' => $company->address,
                'FechaEmision' => $invoice->dateRelease,
            ],
            'Totales' => $totales,
        ];

        if ($type == DgiiInvoiceTypeEnum::creditNote->value) {
            $modDate = $invoice->modifiedDateRelease;
            $dateRelease = $invoice->dateRelease;

            $modTimestamp = strtotime($modDate);
            $dateTimestamp = strtotime($dateRelease);

            $diffSeconds = $modTimestamp - $dateTimestamp;
            $diffDays = abs($diffSeconds) / (60 * 60 * 24);

            $data['IdDoc']['IndicadorNotaCredito'] = $diffDays > 30 ? 1 : 0;
        }

        if ($hasGravado) {
            $data['IdDoc']['IndicadorMontoGravado'] = '0';
        }

        if (! empty($invoice->paymentDeadline)) {
            $data['IdDoc']['FechaLimitePago'] = date('d-m-Y', strtotime($invoice->paymentDeadline));
        }

        if ($invoice->buyerIdentification && $invoice->buyerCorporateName) {
            $data['Comprador'] = [
                'RazonSocialComprador' => $invoice->buyerCorporateName,
            ];

            $cleanedIdentification = str_replace(['-', ' '], '', $invoice->buyerIdentification);

            if ($invoice->buyerIsForeigner) {
                $data['Comprador']['IdentificadorExtranjero'] = $invoice->buyerIdentification;
            } else {
                $data['Comprador']['RNCComprador'] = $cleanedIdentification;
            }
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

            if (! empty($line->totalDiscounts) && $line->discountsTable->isNotEmpty()) {
                $item['DescuentoMonto'] = $line->totalDiscounts;
                $item['TablaSubDescuento'] = [];
                foreach ($line->discountsTable as $discount) {
                    $item['TablaSubDescuento'][] = [
                        'TipoSubDescuento' => '$',
                        'MontoSubDescuento' => $discount->amount,
                    ];
                }
            }

            if (! empty($line->totalSurcharges) && $line->surchargesTable->isNotEmpty()) {
                $item['RecargoMonto'] = $line->totalSurcharges;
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

        return $data;
    }
}
