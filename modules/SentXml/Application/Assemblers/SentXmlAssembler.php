<?php

namespace Modules\SentXml\Application\Assemblers;

use Modules\SentXml\Application\DTOs\CompanyDTO;
use Modules\SentXml\Presentation\Http\Requests\StoreInvoiceRequest;

class SentXmlAssembler
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function fromRequest(StoreInvoiceRequest $request, CompanyDTO $companyDTO): array
    {
        $totalAmountTaxed1 = $request->total_amount_taxed_1 ?? collect($request->lines)->where('tax_type', 1)->sum('amount_taxed');
        $totalAmountTaxed2 = $request->total_amount_taxed_2 ?? collect($request->lines)->where('tax_type', 2)->sum('amount_taxed');
        $totalAmountTaxed3 = $request->total_amount_taxed_3 ?? collect($request->lines)->where('tax_type', 3)->sum('amount_taxed');

        $totalTaxes1 = $request->total_taxes_1;
        $totalTaxes2 = $request->total_taxes_2;
        $totalTaxes3 = $request->total_taxes_3 ?? 0;

        $totalExempt = $request->total_exempt ?? collect($request->lines)->where('tax_type', 4)->sum('amount_taxed');

        $type = (int) substr($request->sequence_number, 1, 2);

        $data = [
            'IdDoc' => [
                'TipoeCF' => $type,
                'eNCF' => $request->sequence_number,
                'FechaVencimientoSecuencia' => date('d-m-Y', strtotime($request->sequence_due_date)),
                'TipoIngresos' => '01',
                'TipoPago' => $request->payment_type,
            ],
        ];

        if ($type == 34) {
            $mod_timestamp = strtotime($request->modified_date_release);
            $date_timestamp = strtotime($request->date_release);
            $diff_days = abs($mod_timestamp - $date_timestamp) / 86400;
            $data['IdDoc']['IndicadorNotaCredito'] = $diff_days > 30 ? 1 : 0;
        }

        if ($totalAmountTaxed1 || $totalAmountTaxed2 || $totalAmountTaxed3) {
            $data['IdDoc']['IndicadorMontoGravado'] = '0';
        }

        if (! empty($request->payment_deadline)) {
            $data['IdDoc']['FechaLimitePago'] = date('d-m-Y', strtotime($request->payment_deadline));
        }

        $data['Emisor'] = [
            'RNCEmisor' => $companyDTO?->identification,
            'RazonSocialEmisor' => $companyDTO?->corporateName,
            'DireccionEmisor' => $companyDTO?->address,
            'FechaEmision' => date('d-m-Y', strtotime($request->date_release)),
        ];

        if ($request->buyer_identification && $request->buyer_corporate_name) {
            $data['Comprador'] = [
                'RazonSocialComprador' => $request->buyer_corporate_name,
            ];

            $cleanedIdentification = str_replace(['-', ' '], '', $request->buyer_identification);

            if ($request->buyer_is_foreigner) {
                $data['Comprador']['IdentificadorExtranjero'] = $request->buyer_identification;
            } else {
                $data['Comprador']['RNCComprador'] = $cleanedIdentification;
            }
        }

        $data['Totales'] = [
            'MontoTotal' => $request->total_amount_taxed,
        ];

        if ($totalAmountTaxed1 || $totalAmountTaxed2 || $totalAmountTaxed3) {
            $data['Totales']['MontoGravadoTotal'] = number_format($request->total_amount_taxed, 2, '.', '');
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

        if ($totalTaxes1 || $totalTaxes2 || $totalAmountTaxed3) {
            $data['Totales']['TotalITBIS'] = $request->total_taxes;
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

        if ($type == 41) {
            $data['Totales']['TotalITBISRetenido'] = 0;
        }

        if (! empty($request->total_itbis_retained)) {
            $data['Totales']['TotalITBISRetenido'] = $request->total_itbis_retained;
        }

        if (! empty($request->total_isr_retained)) {
            $data['Totales']['TotalISRRetencion'] = $request->total_isr_retained;
        }

        $data['DetallesItems'] = [];

        $key = 0;
        foreach ($request->lines as $line) {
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

            if (in_array($type, [43, 44, 47])) {
                $item['IndicadorFacturacion'] = 4;
            }

            if ($type == 46) {
                $item['IndicadorFacturacion'] = 3;
            }

            if (! empty($line['retention_type'])) {
                $item['Retencion'] = [
                    'IndicadorAgenteRetencionoPercepcion' => $line['retention_type'],
                ];

                if ($type == 41) {
                    $item['Retencion']['MontoITBISRetenido'] = 0;
                }

                if (! empty($line['itbis_amount_retained'])) {
                    $item['Retencion']['MontoITBISRetenido'] = $line['itbis_amount_retained'];
                }

                if (! empty($line['isr_amount_retained'])) {
                    $item['Retencion']['MontoISRRetenido'] = $line['isr_amount_retained'];
                }
            }

            if (! empty($line['total_discounts']) && ! empty($line['discounts_table'])) {
                $item['DescuentoMonto'] = $line['total_discounts'];
                $item['TablaSubDescuento'] = [];
                foreach ($line['discounts_table'] as $discount) {
                    $item['TablaSubDescuento'][] = [
                        'TipoSubDescuento' => '$',
                        'MontoSubDescuento' => $discount['amount'],
                    ];
                }
            }

            if (! empty($line['total_surcharges']) && ! empty($line['surcharges_table'])) {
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

        if (! empty($request->modification_code)) {
            $data['InformacionReferencia'] = [
                'NCFModificado' => $request->modified_sequence_number,
                'FechaNCFModificado' => date('d-m-Y', strtotime($request->modified_date_release)),
                'CodigoModificacion' => $request->modification_code,
            ];
        }

        return $data;
    }
}
