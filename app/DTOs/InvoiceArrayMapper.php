<?php

namespace App\DTOs;

use App\Enums\InvoiceType;
use App\Enums\TaxType;
use App\Models\Invoice;
use Illuminate\Database\Eloquent\Model;

class InvoiceArrayMapper
{
    public function map(Invoice|Model $invoice): array
    {
        $data = [
            'IdDoc' => [
                'TipoeCF' => $invoice?->type?->value,
                'eNCF' => $invoice?->sequence_number,
                'FechaVencimientoSecuencia' => date('d-m-Y', strtotime($invoice?->sequence_due_date)),
                'TipoIngresos' => '01',
                'TipoPago' => $invoice?->payment_type?->value,
            ],
        ];

        if ($invoice?->type == InvoiceType::creditNote) {
            $mod_date = $invoice?->modified_date_release;
            $date_release = $invoice?->date_release;

            $mod_timestamp = strtotime($mod_date);
            $date_timestamp = strtotime($date_release);

            $diff_seconds = $mod_timestamp - $date_timestamp;
            $diff_days = abs($diff_seconds) / (60 * 60 * 24);

            $data['IdDoc']['IndicadorNotaCredito'] = $diff_days > 30 ? 1 : 0;
        }

        if ($invoice?->total_amount_taxed1 != null || $invoice?->total_amount_taxed2 != null || $invoice?->total_amount_taxed3 != null) {
            $data['IdDoc']['IndicadorMontoGravado'] = '0';
        }

        if (! empty($invoice?->payment_deadline)) {
            $data['IdDoc']['FechaLimitePago'] = date('d-m-Y', strtotime($invoice?->payment_deadline));
        }

        $data['Emisor'] = [
            'RNCEmisor' => $invoice?->company?->identification,
            'RazonSocialEmisor' => $invoice?->company?->corporate_name,
            'DireccionEmisor' => $invoice?->company?->address,
            'FechaEmision' => date('d-m-Y', strtotime($invoice?->date_release)),
        ];

        if ($invoice?->buyer_identification && $invoice?->buyer_corporate_name) {
            $data['Comprador'] = [
                'RazonSocialComprador' => $invoice?->buyer_corporate_name,
            ];

            $cleanedIdentification = str_replace(['-', ' '], '', $invoice?->buyer_identification);

            if ($invoice?->buyer_is_foreigner) {
                $data['Comprador']['IdentificadorExtranjero'] = $invoice?->buyer_identification;
            } else {
                $data['Comprador']['RNCComprador'] = $cleanedIdentification;
            }
        }

        $data['Totales'] = [
            'MontoTotal' => $invoice?->total_amount,
        ];

        if ($invoice?->total_amount_taxed1 != null || $invoice?->total_amount_taxed2 != null || $invoice?->total_amount_taxed3 != null) {
            $data['Totales']['MontoGravadoTotal'] = $invoice?->total_amount_taxed;
        }

        if (! empty($invoice?->total_amount_taxed1)) {
            $data['Totales']['MontoGravadoI1'] = number_format($invoice?->total_amount_taxed1, 2, '.', '');
        }

        if (! empty($invoice?->total_amount_taxed2)) {
            $data['Totales']['MontoGravadoI2'] = number_format($invoice?->total_amount_taxed2, 2, '.', '');
        }

        if (! empty($invoice?->total_amount_taxed3)) {
            $data['Totales']['MontoGravadoI3'] = number_format($invoice?->total_amount_taxed3, 2, '.', '');
        }

        if (! empty($invoice?->total_exempt)) {
            $data['Totales']['MontoExento'] = number_format($invoice?->total_exempt, 2, '.', '');
        }

        if (! empty($invoice?->total_taxes1)) {
            $data['Totales']['ITBIS1'] = 18;
        }

        if (! empty($invoice?->total_taxes2)) {
            $data['Totales']['ITBIS2'] = 16;
        }

        if (! empty($invoice?->total_amount_taxed3)) {
            $data['Totales']['ITBIS3'] = 0;
        }

        if ($invoice?->total_taxes1 != null || $invoice?->total_taxes2 != null || $invoice?->total_amount_taxed3 != null) {
            $data['Totales']['TotalITBIS'] = $invoice?->total_taxes;
        }

        if (! empty($invoice?->total_taxes1)) {
            $data['Totales']['TotalITBIS1'] = number_format($invoice?->total_taxes1, 2, '.', '');
        }

        if (! empty($invoice?->total_taxes2)) {
            $data['Totales']['TotalITBIS2'] = number_format($invoice?->total_taxes2, 2, '.', '');
        }

        if (! empty($invoice?->total_amount_taxed3)) {
            $data['Totales']['TotalITBIS3'] = 0.00;
        }

        if ($invoice?->type == InvoiceType::electronicPurchases) {
            $data['Totales']['TotalITBISRetenido'] = 0;
        }

        if (! empty($invoice?->total_itbis_retained)) {
            $data['Totales']['TotalITBISRetenido'] = $invoice?->total_itbis_retained;
        }

        if (! empty($invoice?->total_isr_retained)) {
            $data['Totales']['TotalISRRetencion'] = $invoice?->total_isr_retained;
        }

        $data['DetallesItems'] = [];

        $key = 0;
        foreach ($invoice?->lines as $line) {
            $key++;

            $item = [
                'NumeroLinea' => $key,
                'IndicadorFacturacion' => $line?->tax_type?->value,
                'NombreItem' => $line?->name,
                'IndicadorBienoServicio' => $line?->type?->value,
                'CantidadItem' => $line?->quantity,
                'PrecioUnitarioItem' => $line?->unit_price,
                'MontoItem' => $line?->amount_taxed,
            ];

            if (in_array($invoice?->type, [InvoiceType::minorExpense, InvoiceType::specialRegime, InvoiceType::electronicForeignPayments])) {
                $item['IndicadorFacturacion'] = TaxType::exempt?->value;
            }

            if ($invoice?->type == InvoiceType::electronicExports) {
                $item['IndicadorFacturacion'] = TaxType::itbis0?->value;
            }

            if (! empty($line?->retention_type)) {
                $item['Retencion'] = [
                    'IndicadorAgenteRetencionoPercepcion' => $line?->retention_type?->value,
                ];

                if ($invoice?->type == InvoiceType::electronicPurchases) {
                    $item['Retencion']['MontoITBISRetenido'] = 0;
                }

                if (! empty($line?->itbis_amount_retained)) {
                    $item['Retencion']['MontoITBISRetenido'] = $line?->itbis_amount_retained;
                }

                if (! empty($line?->isr_amount_retained)) {
                    $item['Retencion']['MontoISRRetenido'] = $line?->isr_amount_retained;
                }
            }

            if (! empty($line?->total_discounts) and ! empty($line?->discounts_table)) {
                $item['DescuentoMonto'] = $line?->total_discounts;
                $item['TablaSubDescuento'] = [];
                foreach ($line?->discounts_table as $discount) {
                    $item['TablaSubDescuento'][] = [
                        'TipoSubDescuento' => '$',
                        'MontoSubDescuento' => $discount['amount'],
                    ];
                }
            }

            if (! empty($line?->total_surcharges) and ! empty($line?->surcharges_table)) {
                $item['RecargoMonto'] = $line?->total_surcharges;
                $item['TablaSubRecargo'] = [];
                foreach ($line?->surcharges_table as $surcharge) {
                    $item['TablaSubRecargo'][] = [
                        'TipoSubRecargo' => '$',
                        'MontoSubRecargo' => $surcharge['amount'],
                    ];
                }
            }

            $data['DetallesItems'][] = $item;
        }

        if (! empty($invoice?->modification_code)) {
            $data['InformacionReferencia'] = [
                'NCFModificado' => $invoice?->modified_sequence_number,
                'FechaNCFModificado' => date('d-m-Y', strtotime($invoice?->modified_date_release)),
                'CodigoModificacion' => $invoice?->modification_code,
            ];
        }

        return $data;
    }
}
