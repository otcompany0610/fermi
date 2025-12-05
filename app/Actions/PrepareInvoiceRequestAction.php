<?php

namespace App\Actions;

use App\Enums\InvoiceType;
use App\Enums\TaxType;
use App\Models\Company;

class PrepareInvoiceRequestAction
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function handle(Company $company, array $request): array
    {
        $lines = collect($request['lines']);

        $totalAmountTaxed1 = $request['total_amount_taxed_1'] ?? $lines->where('tax_type', 1)->sum('amount_taxed');
        $totalAmountTaxed2 = $request['total_amount_taxed_2'] ?? $lines->where('tax_type', 2)->sum('amount_taxed');
        $totalAmountTaxed3 = $request['total_amount_taxed_3'] ?? $lines->where('tax_type', 3)->sum('amount_taxed');

        $totalTaxes1 = $request['total_taxes_1'] ?? $lines->where('tax_type', 1)->sum('taxes');
        $totalTaxes2 = $request['total_taxes_2'] ?? $lines->where('tax_type', 2)->sum('taxes');
        $totalTaxes3 = $request['total_taxes_3'] ?? $lines->where('tax_type', 3)->sum('taxes');

        $totalExempt = $request['total_exempt'] ?? $lines->where('tax_type', 4)->sum('amount_taxed');

        $type = (int) substr($request['sequence_number'], 1, 2);

        $data = [
            'IdDoc' => [
                'TipoeCF' => $type,
                'eNCF' => $request['sequence_number'],
                'FechaVencimientoSecuencia' => date('d-m-Y', strtotime($request['sequence_due_date'])),
                'TipoIngresos' => '01',
                'TipoPago' => $request['payment_type'],
            ],
        ];

        if ($type == InvoiceType::creditNote->value) {
            $mod_date = $request['modified_date_release'];
            $date_release = $request['date_release'];

            $mod_timestamp = strtotime($mod_date);
            $date_timestamp = strtotime($date_release);

            $diff_seconds = $mod_timestamp - $date_timestamp;
            $diff_days = abs($diff_seconds) / (60 * 60 * 24);

            $data['IdDoc']['IndicadorNotaCredito'] = $diff_days > 30 ? 1 : 0;
        }

        if ($totalAmountTaxed1 != null || $totalAmountTaxed2 != null || $totalAmountTaxed3 != null) {
            $data['IdDoc']['IndicadorMontoGravado'] = '0';
        }

        if (! empty($request['payment_deadline'])) {
            $data['IdDoc']['FechaLimitePago'] = date('d-m-Y', strtotime($request['payment_deadline']));
        }

        $data['Emisor'] = [
            'RNCEmisor' => $company->identification,
            'RazonSocialEmisor' => $company->corporate_name,
            'DireccionEmisor' => $company->address,
            'FechaEmision' => date('d-m-Y', strtotime($request['date_release'])),
        ];

        if (! empty($request['buyer_identification']) && ! empty($request['buyer_corporate_name'])) {
            $data['Comprador'] = [
                'RazonSocialComprador' => $request['buyer_corporate_name'],
            ];

            $cleanedIdentification = str_replace(['-', ' '], '', $request['buyer_identification']);

            if (isset($request['buyer_is_foreigner'])) {
                $data['Comprador']['IdentificadorExtranjero'] = $request['buyer_identification'];
            } else {
                $data['Comprador']['RNCComprador'] = $cleanedIdentification;
            }
        }

        $data['Totales'] = [
            'MontoTotal' => number_format($request['total_amount'], 2, '.', ''),
        ];

        if ($totalAmountTaxed1 != null || $totalAmountTaxed2 != null || $totalAmountTaxed3 != null) {
            $data['Totales']['MontoGravadoTotal'] = number_format($request['total_amount_taxed'], 2, '.', '');
        }

        if (! empty($totalAmountTaxed1)) {
            $data['Totales']['MontoGravadoI1'] = number_format($totalAmountTaxed1, 2, '.', '');
        }

        if (! empty($totalAmountTaxed2)) {
            $data['Totales']['MontoGravadoI2'] = number_format($totalAmountTaxed2, 2, '.', '');
        }

        if (! empty($totalAmountTaxed3)) {
            $data['Totales']['MontoGravadoI3'] = number_format($totalAmountTaxed3, 2, '.', '');
        }

        if (! empty($totalExempt)) {
            $data['Totales']['MontoExento'] = number_format($totalExempt, 2, '.', '');
        }

        if (! empty($totalTaxes1)) {
            $data['Totales']['ITBIS1'] = 18;
        }

        if (! empty($totalTaxes2)) {
            $data['Totales']['ITBIS2'] = 16;
        }

        if (! empty($totalAmountTaxed3)) {
            $data['Totales']['ITBIS3'] = 0;
        }

        if ($totalTaxes1 != null || $totalTaxes2 != null || $totalAmountTaxed3 != null) {
            $data['Totales']['TotalITBIS'] = number_format($request['total_taxes'], 2, '.', '');
        }

        if (! empty($totalTaxes1)) {
            $data['Totales']['TotalITBIS1'] = number_format($totalTaxes1, 2, '.', '');
        }

        if (! empty($totalTaxes2)) {
            $data['Totales']['TotalITBIS2'] = number_format($totalTaxes2, 2, '.', '');
        }

        if (! empty($totalAmountTaxed3)) {
            $data['Totales']['TotalITBIS3'] = '0.00';
        }

        if ($type == InvoiceType::electronicPurchases->value) {
            $data['Totales']['TotalITBISRetenido'] = 0;
        }

        if (! empty($request['total_itbis_retained'])) {
            $data['Totales']['TotalITBISRetenido'] = number_format($request['total_itbis_retained'], 2, '.', '');
        }

        if (! empty($request['total_isr_retained'])) {
            $data['Totales']['TotalISRRetencion'] = number_format($request['total_isr_retained'], 2, '.', '');
        }

        $data['DetallesItems'] = [];

        $key = 0;
        foreach ($lines as $line) {
            $key++;

            $item = [
                'NumeroLinea' => $key,
                'IndicadorFacturacion' => $line['tax_type'],
                'NombreItem' => $line['name'],
                'IndicadorBienoServicio' => $line['type'],
                'CantidadItem' => $line['quantity'],
                'PrecioUnitarioItem' => $line['unit_price'],
                'MontoItem' => $line['amount_taxed'],
            ];

            if (in_array($line['type'], [InvoiceType::minorExpense->value, InvoiceType::specialRegime->value, InvoiceType::electronicForeignPayments->value])) {
                $item['IndicadorFacturacion'] = TaxType::exempt->value;
            }

            if ($line['type'] == InvoiceType::electronicExports->value) {
                $item['IndicadorFacturacion'] = TaxType::itbis0->value;
            }

            if (! empty($line['retention_type'])) {
                $item['Retencion'] = [
                    'IndicadorAgenteRetencionoPercepcion' => $line['retention_type'],
                ];

                if ($line['type'] == InvoiceType::electronicPurchases->value) {
                    $item['Retencion']['MontoITBISRetenido'] = 0;
                }

                if (! empty($line['itbis_amount_retained'])) {
                    $item['Retencion']['MontoITBISRetenido'] = $line['itbis_amount_retained'];
                }

                if (! empty($line['isr_amount_retained'])) {
                    $item['Retencion']['MontoISRRetenido'] = $line['isr_amount_retained'];
                }
            }

            if (! empty($line['total_discounts']) and ! empty($line['discounts_table'])) {
                $item['DescuentoMonto'] = $line['total_discounts'];
                $item['TablaSubDescuento'] = [];
                foreach ($line['discounts_table'] as $discount) {
                    $item['TablaSubDescuento'][] = [
                        'TipoSubDescuento' => '$',
                        'MontoSubDescuento' => $discount['amount'],
                    ];
                }
            }

            if (! empty($line['total_surcharges']) and ! empty($line['surcharges_table'])) {
                $item['RecargoMonto'] = $line['total_surcharges'];
                $item['TablaSubRecargo'] = [];
                foreach ($line['surcharges_table'] as $surcharge) {
                    $item['TablaSubRecargo'][] = [
                        'TipoSubRecargo' => '$',
                        'MontoSubRecargo' => $surcharge['amount'],
                    ];
                }
            }

            $data['DetallesItems'][] = $item;
        }

        if (! empty($request['modification_code'])) {
            $data['InformacionReferencia'] = [
                'NCFModificado' => $request['modified_sequence_number'],
                'FechaNCFModificado' => date('d-m-Y', strtotime($request['modified_date_release'])),
                'CodigoModificacion' => $request['modification_code'],
            ];
        }

        if (isset($request['discounts_surcharges'])) {
            foreach ($request['discounts_surcharges'] as $key => $discountsSurcharge) {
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
