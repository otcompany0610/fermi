<?php

namespace App\Actions\Company;

use App\Enums\InvoiceType;
use App\Enums\TaxType;
use App\Models\Invoice;
use Illuminate\Database\Eloquent\Model;

class BuildInvoiceRequestUseCase
{
    public function map(Invoice|Model $invoice, ?array $requestData = []): array
    {
        $totalAmountTaxed1 = $requestData['total_amount_taxed_1'] ?? collect($requestData['lines'])->where('tax_type', 1)->sum('amount_taxed');
        $totalAmountTaxed2 = $requestData['total_amount_taxed_2'] ?? collect($requestData['lines'])->where('tax_type', 2)->sum('amount_taxed');
        $totalAmountTaxed3 = $requestData['total_amount_taxed_3'] ?? collect($requestData['lines'])->where('tax_type', 3)->sum('amount_taxed');

        $totalTaxes1 = $requestData['total_taxes_1'] ?? collect($requestData['lines'])->where('tax_type', 1)->sum('taxes');
        $totalTaxes2 = $requestData['total_taxes_2'] ?? collect($requestData['lines'])->where('tax_type', 2)->sum('taxes');
        $totalTaxes3 = $requestData['total_taxes_3'] ?? collect($requestData['lines'])->where('tax_type', 3)->sum('taxes');

        $totalExempt = !isset($requestData['total_exempt']) ? $invoice?->total_exempt : $requestData['total_exempt'];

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

        if ($totalAmountTaxed1 != null || $totalAmountTaxed2 != null || $totalAmountTaxed3 != null) {
            $data['IdDoc']['IndicadorMontoGravado'] = '0';
        }

        if (!empty($invoice?->payment_deadline)) {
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
            'MontoTotal' => number_format($requestData['total_amount'], 2, '.', ''),
        ];

        if ($totalAmountTaxed1 != null || $totalAmountTaxed2 != null || $totalAmountTaxed3 != null) {
            $data['Totales']['MontoGravadoTotal'] = number_format($requestData['total_amount_taxed'], 2, '.', '');
        }

        if (!empty($totalAmountTaxed1)) {
            $data['Totales']['MontoGravadoI1'] = number_format($totalAmountTaxed1, 2, '.', '');
        }

        if (!empty($totalAmountTaxed2)) {
            $data['Totales']['MontoGravadoI2'] = number_format($totalAmountTaxed2, 2, '.', '');
        }

        if (!empty($totalAmountTaxed3)) {
            $data['Totales']['MontoGravadoI3'] = number_format($totalAmountTaxed3, 2, '.', '');
        }

        if (!empty($totalExempt)) {
            $data['Totales']['MontoExento'] = number_format($totalExempt, 2, '.', '');
        }

        if (!empty($totalTaxes1)) {
            $data['Totales']['ITBIS1'] = 18;
        }

        if (!empty($totalTaxes2)) {
            $data['Totales']['ITBIS2'] = 16;
        }

        if (!empty($totalAmountTaxed3)) {
            $data['Totales']['ITBIS3'] = 0;
        }

        if ($totalTaxes1 != null || $totalTaxes2 != null || $totalAmountTaxed3 != null) {
            $data['Totales']['TotalITBIS'] = number_format($requestData['total_taxes'], 2, '.', '');
        }

        if (!empty($totalTaxes1)) {
            $data['Totales']['TotalITBIS1'] = number_format($totalTaxes1, 2, '.', '');
        }

        if (!empty($totalTaxes2)) {
            $data['Totales']['TotalITBIS2'] = number_format($totalTaxes2, 2, '.', '');
        }

        if (!empty($totalAmountTaxed3)) {
            $data['Totales']['TotalITBIS3'] = '0.00';
        }

        if ($invoice?->type == InvoiceType::electronicPurchases) {
            $data['Totales']['TotalITBISRetenido'] = 0;
        }

        if (!empty($requestData['total_itbis_retained'])) {
            $data['Totales']['TotalITBISRetenido'] = number_format($requestData['total_itbis_retained'], 2, '.', '');
        }

        if (!empty($requestData['total_isr_retained'])) {
            $data['Totales']['TotalISRRetencion'] = number_format($requestData['total_isr_retained'], 2, '.', '');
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

            if (!empty($line?->retention_type)) {
                $item['Retencion'] = [
                    'IndicadorAgenteRetencionoPercepcion' => $line?->retention_type?->value,
                ];

                if ($invoice?->type == InvoiceType::electronicPurchases) {
                    $item['Retencion']['MontoITBISRetenido'] = 0;
                }

                if (!empty($line?->itbis_amount_retained)) {
                    $item['Retencion']['MontoITBISRetenido'] = $line?->itbis_amount_retained;
                }

                if (!empty($line?->isr_amount_retained)) {
                    $item['Retencion']['MontoISRRetenido'] = $line?->isr_amount_retained;
                }
            }

            if (!empty($line?->total_discounts) and !empty($line?->discounts_table)) {
                $item['DescuentoMonto'] = $line?->total_discounts;
                $item['TablaSubDescuento'] = [];
                foreach ($line?->discounts_table as $discount) {
                    $item['TablaSubDescuento'][] = [
                        'TipoSubDescuento' => '$',
                        'MontoSubDescuento' => $discount['amount'],
                    ];
                }
            }

            if (!empty($line?->total_surcharges) and !empty($line?->surcharges_table)) {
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

        if (!empty($invoice?->modification_code)) {
            $data['InformacionReferencia'] = [
                'NCFModificado' => $invoice?->modified_sequence_number,
                'FechaNCFModificado' => date('d-m-Y', strtotime($invoice?->modified_date_release)),
                'CodigoModificacion' => $invoice?->modification_code,
            ];
        }

        if (isset($requestData['discounts_surcharges'])) {
            foreach ($requestData['discounts_surcharges'] as $key => $discountsSurcharge) {
                $data['DescuentosORecargos'][] = [
                    'NumeroLinea' => $key + 1,
                    'TipoAjuste' => $discountsSurcharge['adjustment_type'],
//                    'IndicadorNorma1007' => $discountsSurcharge['norm_1007_indicator'],
//                    'DescripcionDescuentooRecargo' => $discountsSurcharge['discount_or_charge_description'],
                    'TipoValor' => $discountsSurcharge['value_type'],
//                    'ValorDescuentooRecargo' => $discountsSurcharge['discount_or_charge_value'],
                    'MontoDescuentooRecargo' => $discountsSurcharge['discount_or_charge_amount'],
//                    'MontoDescuentooRecargoOtraMoneda' => $discountsSurcharge['discount_or_charge_amount_foreign'],
                    'IndicadorFacturacionDescuentooRecargo' => $discountsSurcharge['billing_discount_or_charge_indicator'],
                ];
            }
        }

        return $data;
    }
}
