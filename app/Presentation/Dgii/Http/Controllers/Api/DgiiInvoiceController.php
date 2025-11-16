<?php

namespace Modules\Dgii\Presentation\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use Modules\Dgii\Application\Assemblers\InvoiceAssembler;
use Modules\Dgii\Application\DTOs\DiscountDTO;
use Modules\Dgii\Application\DTOs\InvoiceDTO;
use Modules\Dgii\Application\DTOs\InvoiceLineDTO;
use Modules\Dgii\Application\DTOs\SurchargeDTO;
use Modules\Dgii\Domain\Enums\InvoiceType;
use Modules\Dgii\Presentation\Http\Requests\Invoice\StoreInvoiceRequest;

class DgiiInvoiceController extends Controller
{
    public function __construct(protected InvoiceAssembler $invoiceAssembler) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreInvoiceRequest $request, string $tenant)
    {
        $invoice = $this->invoiceAssembler->fromRequest($request);

        $company = Company::find($tenant);

        $data = [
            'IdDoc' => [
                'TipoeCF' => (int) substr($invoice->sequenceNumber, 1, 2),
                'eNCF' => $invoice->sequenceNumber,
                'FechaVencimientoSecuencia' => $invoice->sequenceDueDate,
                'TipoIngresos' => '01',
                'TipoPago' => $invoice->paymentType,
            ],
        ];

        if ($invoice->type == InvoiceType::creditNote->value) {
            $mod_date = $invoice->modifiedDateRelease;
            $date_release = $invoice->dateRelease;

            $mod_timestamp = strtotime($mod_date);
            $date_timestamp = strtotime($date_release);

            $diff_seconds = $mod_timestamp - $date_timestamp;
            $diff_days = abs($diff_seconds) / (60 * 60 * 24);

            $data['IdDoc']['IndicadorNotaCredito'] = $diff_days > 30 ? 1 : 0;
        }

        if ($invoice->total_amount_taxed1 != null || $invoice->total_amount_taxed2 != null || $invoice->total_amount_taxed3 != null) {
            $data['IdDoc']['IndicadorMontoGravado'] = '0';
        }

        if (! empty($invoice->payment_deadline)) {
            $data['IdDoc']['FechaLimitePago'] = date('d-m-Y', strtotime($invoice->payment_deadline));
        }

        $data['Emisor'] = [
            'RNCEmisor' => $company->identification,
            'RazonSocialEmisor' => $company->corporate_name,
            'DireccionEmisor' => $company->address,
            'FechaEmision' => $invoice->dateRelease,
        ];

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

        $data['Totales'] = [
            'MontoTotal' => $invoice->totalAmount,
        ];

        if ($invoice->total_amount_taxed1 != null || $invoice->total_amount_taxed2 != null || $invoice->total_amount_taxed3 != null) {
            $data['Totales']['MontoGravadoTotal'] = $invoice->totalAmountTaxed;
        }

        if (! empty($invoice->total_amount_taxed1)) {
            $data['Totales']['MontoGravadoI1'] = $invoice->total_amount_taxed1, 2, '.', '');
        }

        if (! empty($invoice->total_amount_taxed2)) {
            $data['Totales']['MontoGravadoI2'] = $invoice->total_amount_taxed2, 2, '.', '');
        }

        if (! empty($invoice->total_amount_taxed3)) {
            $data['Totales']['MontoGravadoI3'] = $invoice->total_amount_taxed3, 2, '.', '');
        }

        if (! empty($invoice->total_exempt)) {
            $data['Totales']['MontoExento'] = $invoice->total_exempt, 2, '.', '');
        }

        if (! empty($invoice->total_taxes1)) {
            $data['Totales']['ITBIS1'] = 18;
        }

        if (! empty($invoice->total_taxes2)) {
            $data['Totales']['ITBIS2'] = 16;
        }

        if (! empty($invoice->total_amount_taxed3)) {
            $data['Totales']['ITBIS3'] = 0;
        }

        if ($invoice->total_taxes1 != null || $invoice->total_taxes2 != null || $invoice->total_amount_taxed3 != null) {
            $data['Totales']['TotalITBIS'] = $invoice->total_taxes;
        }

        if (! empty($invoice->total_taxes1)) {
            $data['Totales']['TotalITBIS1'] = $invoice->total_taxes1, 2, '.', '');
        }

        if (! empty($invoice->total_taxes2)) {
            $data['Totales']['TotalITBIS2'] = $invoice->total_taxes2, 2, '.', '');
        }

        if (! empty($invoice->total_amount_taxed3)) {
            $data['Totales']['TotalITBIS3'] = 0.00;
        }

        if ($invoice->type == InvoiceType::electronicPurchases) {
            $data['Totales']['TotalITBISRetenido'] = 0;
        }

        if (! empty($invoice->total_itbis_retained)) {
            $data['Totales']['TotalITBISRetenido'] = $invoice->total_itbis_retained;
        }

        if (! empty($invoice->total_isr_retained)) {
            $data['Totales']['TotalISRRetencion'] = $invoice->total_isr_retained;
        }

        $data['DetallesItems'] = [];

        $key = 0;
        foreach ($invoice->lines as $line) {
            $key++;

            $item = [
                'NumeroLinea' => $key,
                'IndicadorFacturacion' => $line->tax_type->value,
                'NombreItem' => $line->name,
                'IndicadorBienoServicio' => $line->type->value,
                'CantidadItem' => $line->quantity,
                'PrecioUnitarioItem' => $line->unit_price,
                'MontoItem' => $line->amount_taxed,
            ];

            if (in_array($invoice->type, [InvoiceType::minorExpense, InvoiceType::specialRegime, InvoiceType::electronicForeignPayments])) {
                $item['IndicadorFacturacion'] = TaxType::exempt->value;
            }

            if ($invoice->type == InvoiceType::electronicExports) {
                $item['IndicadorFacturacion'] = TaxType::itbis0->value;
            }

            if (! empty($line->retention_type)) {
                $item['Retencion'] = [
                    'IndicadorAgenteRetencionoPercepcion' => $line->retention_type->value,
                ];

                if ($invoice->type == InvoiceType::electronicPurchases) {
                    $item['Retencion']['MontoITBISRetenido'] = 0;
                }

                if (! empty($line->itbis_amount_retained)) {
                    $item['Retencion']['MontoITBISRetenido'] = $line->itbis_amount_retained;
                }

                if (! empty($line->isr_amount_retained)) {
                    $item['Retencion']['MontoISRRetenido'] = $line->isr_amount_retained;
                }
            }

            if (! empty($line->total_discounts) and ! empty($line->discounts_table)) {
                $item['DescuentoMonto'] = $line->total_discounts;
                $item['TablaSubDescuento'] = [];
                foreach ($line->discounts_table as $discount) {
                    $item['TablaSubDescuento'][] = [
                        'TipoSubDescuento' => '$',
                        'MontoSubDescuento' => $discount['amount'],
                    ];
                }
            }

            if (! empty($line->total_surcharges) and ! empty($line->surcharges_table)) {
                $item['RecargoMonto'] = $line->total_surcharges;
                $item['TablaSubRecargo'] = [];
                foreach ($line->surcharges_table as $surcharge) {
                    $item['TablaSubRecargo'][] = [
                        'TipoSubRecargo' => '$',
                        'MontoSubRecargo' => $surcharge['amount'],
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

        dd($data);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
