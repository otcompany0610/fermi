<?php

namespace App\Http\Requests\Company;

use App\Enums\InvoiceType;
use App\Enums\Status;
use App\Http\Requests\Company\Invoice\ConsumeInvoiceRequest;
use App\Http\Requests\Company\Invoice\CreditNoteRequest;
use App\Http\Requests\Company\Invoice\DebitNoteRequest;
use App\Http\Requests\Company\Invoice\ElectronicExportsRequest;
use App\Http\Requests\Company\Invoice\ElectronicForeignPaymentsRequest;
use App\Http\Requests\Company\Invoice\ElectronicGovernmentRequest;
use App\Http\Requests\Company\Invoice\ElectronicPurchasesRequest;
use App\Http\Requests\Company\Invoice\FiscalInvoiceRequest;
use App\Http\Requests\Company\Invoice\MinorExpenseRequest;
use App\Http\Requests\Company\Invoice\ResumeConsumeInvoiceRequest;
use App\Http\Requests\Company\Invoice\SpecialRegimeRequest;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Http\FormRequest;

class StoreInvoiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'sequence_number' => [
                'required', 'string', 'size:13',
                function ($attribute, $value, $fail) {
                    if (
                        $this->company
                            ->xmls()
                            ->where('sequence_number', $value)
                            ->whereHas('dgiiResponses', function (Builder $query) {
                                $query->where('sequence_consumed', true);
                            })
                            ->exists()
                    ) {
                        $fail(__('Sequence consumed'));
                    }
                },
                function ($attribute, $value, $fail) {
                    if (
                        $this->company
                            ->xmls()
                            ->where('sequence_number', $value)
                            ->whereHas('dgiiResponses', function (Builder $query) {
                                $query
                                    ->where('status', Status::state1)
                                    ->whereNull('track_id');
                            })
                            ->exists()
                    ) {
                        $fail('En espera de respuesta del servicio.');
                    }
                },
            ],
            'observations' => ['nullable', 'string'],
            'total_amount' => ['required', 'numeric', 'min:0'],
            'date_release' => ['required', 'date'],
            'lines' => ['array', 'required', 'max:200'],
            'signed_xml_base64' => ['nullable', 'string'],
            'total_amount_taxed_1' => ['nullable', 'numeric', 'min:0'],
            'total_amount_taxed_2' => ['nullable', 'numeric', 'min:0'],
            'total_amount_taxed_3' => ['nullable', 'numeric', 'min:0'],
            'total_exempt' => ['nullable', 'numeric', 'min:0'],
            'total_taxes_1' => ['nullable', 'numeric', 'min:0'],
            'total_taxes_2' => ['nullable', 'numeric', 'min:0'],
            'total_taxes_3' => ['nullable', 'numeric', 'min:0'],
            'discounts_surcharges' => ['nullable', 'array'],
        ];

        $sequenceNumberType = InvoiceType::getTypeFromSequenceNumber($this->get('sequence_number'));
        $total = $this->get('total_amount');

        $invoiceRules = match ($sequenceNumberType) {
            InvoiceType::fiscalInvoice->value => new FiscalInvoiceRequest()->rules(),
            InvoiceType::consumeInvoice->value => $total < config('dgii.rules.fc_limit')
                ? new ResumeConsumeInvoiceRequest()->rules()
                : new ConsumeInvoiceRequest()->rules(),
            InvoiceType::debitNote->value => new DebitNoteRequest()->rules(),
            InvoiceType::creditNote->value => new CreditNoteRequest()->rules(),
            InvoiceType::electronicPurchases->value => new ElectronicPurchasesRequest()->rules(),
            InvoiceType::minorExpense->value => new MinorExpenseRequest()->rules(),
            InvoiceType::specialRegime->value => new SpecialRegimeRequest()->rules(),
            InvoiceType::electronicGovernment->value => new ElectronicGovernmentRequest()->rules(),
            InvoiceType::electronicExports->value => new ElectronicExportsRequest()->rules(),
            InvoiceType::electronicForeignPayments->value => new ElectronicForeignPaymentsRequest()->rules(),
        };

        return array_merge($rules, $invoiceRules);

        //        return [
        //            'company_id' => ['required', 'uuid'],
        //
        //            'sequence_number' => ['required', 'string', 'size:13', new SequenceConsumed($this->tenant)],
        //            'total_amount' => ['required', 'numeric', 'min:0'],
        //
        //            'date_release' => ['required', 'date'],
        //            'sequence_due_date' => [
        //                Rule::requiredIf(function () {
        //                    $type = InvoiceType::getTypeFromSequenceNumber($this->get('sequence_number'));
        //                    $value = $this->get('sequence_due_date');
        //
        //                    $condition1 = !$value;
        //                    $condition2 = !in_array($type, [
        //                        InvoiceType::consumeInvoice->value,
        //                        InvoiceType::creditNote->value,
        //                    ], true);
        //
        //                    return $condition1 && $condition2;
        //                }),
        //                'date_format:d-m-Y,Y-m-d',
        //                'after:date_release',
        //            ],
        //
        //            'payment_type' => [
        //                Rule::requiredIf(function () {
        //                    $type = InvoiceType::getTypeFromSequenceNumber($this->get('sequence_number'));
        //                    $value = $this->get('payment_type');
        //
        //                    if ($type === InvoiceType::fiscalInvoice->value) {
        //                        $condition1 = $value;
        //                        $condition2 = $value === PaymentType::free->value;
        //
        //                        return $condition1 && $condition2;
        //                    }
        //
        //                    $condition1 = !$value;
        //                    $condition2 = !in_array($type, [
        //                        InvoiceType::minorExpense->value,
        //                        InvoiceType::electronicForeignPayments->value,
        //                    ], true);
        //
        //                    return $condition1 && $condition2;
        //                }),
        //                Rule::enum(PaymentType::class),
        //            ],
        //            'payment_deadline' => ['required_if:payment_type,' . PaymentType::credit->value, 'date_format:d-m-Y,Y-m-d'],
        //
        //            'buyer_identification' => [
        //                Rule::requiredIf(function () {
        //                    $type = InvoiceType::getTypeFromSequenceNumber($this->get('sequence_number'));
        //                    $value = $this->get('buyer_identification');
        //
        //                    if ($type === InvoiceType::consumeInvoice->value) {
        //                        $condition1 = !$value;
        //                        $condition2 = $this->get('total_amount') >= config('dgii.rules.fc_limit');
        //
        //                        return $condition1 && $condition2;
        //                    }
        //
        //                    $condition1 = !$value;
        //                    $condition2 = in_array($type, [
        //                        InvoiceType::fiscalInvoice->value,
        //                        InvoiceType::electronicPurchases->value,
        //                        InvoiceType::electronicGovernment->value,
        //                    ], true);
        //
        //                    return $condition1 && $condition2;
        //                }),
        //                'string',
        //                'min:9',
        //                'max:11',
        //            ],
        //            'buyer_corporate_name' => [
        //                'string',
        //                'nullable',
        //                'max:150',
        //            ],
        //            'buyer_is_foreigner' => ['nullable', 'boolean'],
        //
        //            'total_amount_taxed' => ['required', 'numeric', 'min:0'],
        //            'total_taxes' => ['required', 'numeric', 'min:0'],
        //            'total_itbis_retained' => ['nullable', 'numeric', 'min:0'],
        //            'total_isr_retained' => ['nullable', 'numeric', 'min:0'],
        //            'total_discounts' => ['nullable', 'numeric', 'min:0'],
        //            'total_surcharges' => ['nullable', 'numeric', 'min:0'],
        //
        //            'lines' => ['array', 'required', 'max:200'],
        //            'lines.*.type' => [
        //                'required',
        //                Rule::enum(InvoiceLineType::class),
        //                new ServiceType($this->get('sequence_number')),
        //            ],
        //            'lines.*.tax_type' => [
        //                'required',
        //                Rule::enum(TaxType::class),
        //                new ExemptTax($this->get('sequence_number')),
        //            ],
        //            'lines.*.unit_price' => ['required', 'numeric', 'min:0'],
        //            'lines.*.retention_type' => ['nullable', Rule::enum(RetentionType::class)],
        //            'lines.*.amount_taxed' => ['required', 'numeric', 'min:0'],
        //            'lines.*.taxes' => ['nullable', 'numeric', 'min:0'],
        //            'lines.*.amount' => ['required', 'numeric', 'min:0'],
        //            'lines.*.quantity' => ['required', 'integer', 'min:1'],
        //            'lines.*.name' => ['required', 'string', 'max:80'],
        //            'lines.*.itbis_amount_retained' => ['required_with:lines.*.retention_type', 'numeric', 'min:0'],
        //            'lines.*.isr_amount_retained'   => ['required_with:lines.*.retention_type', 'numeric', 'min:0'],
        //
        //            'lines.*.total_discounts' => ['nullable', 'numeric', 'min:0'],
        //            'lines.*.discounts_table' => ['nullable', 'array'],
        //            'lines.*.discounts_table.*.amount' => ['required_with:discounts_table', 'numeric'],
        //
        //            'lines.*.total_surcharges' => ['nullable', 'numeric', 'min:0'],
        //            'lines.*.surcharges_table' => ['nullable', 'array'],
        //            'lines.*.surcharges_table.*.amount' => ['required_with:surcharges_table', 'numeric'],
        //
        //            'modified_sequence_number' => [
        //                Rule::requiredIf(function () {
        //                    $type = InvoiceType::getTypeFromSequenceNumber($this->get('sequence_number'));
        //
        //                    return in_array($type, [
        //                        InvoiceType::creditNote->value,
        //                        InvoiceType::debitNote->value,
        //                    ], true);
        //                }),
        //                'string',
        //                'min:11',
        //                'max:13',
        //            ],
        //            'modified_date_release' => [
        //                Rule::requiredIf(function () {
        //                    $type = InvoiceType::getTypeFromSequenceNumber($this->get('sequence_number'));
        //
        //                    return in_array($type, [
        //                        InvoiceType::creditNote->value,
        //                        InvoiceType::debitNote->value,
        //                    ], true);
        //                }),
        //                'date',
        //            ],
        //            'modification_code' => [
        //                Rule::requiredIf(function () {
        //                    $type = InvoiceType::getTypeFromSequenceNumber($this->get('sequence_number'));
        //
        //                    return in_array($type, [
        //                        InvoiceType::creditNote->value,
        //                        InvoiceType::debitNote->value,
        //                    ], true);
        //                }),
        //                Rule::enum(ModificationCode::class),
        //            ],
        //
        //            'signed_xml_base64' => ['nullable', 'string'],
        //        ];
    }

    public function attributes(): array
    {
        return [
            'company_id' => 'empresa',
            'sequence_number' => 'número de secuencia',
            'total_amount' => 'monto total',

            'date_release' => 'fecha de emisión',
            'sequence_due_date' => 'fecha de vencimiento',

            'payment_type' => 'tipo de pago',
            'payment_deadline' => 'plazo de pago',

            'buyer_identification' => 'identificación del comprador',
            'buyer_corporate_name' => 'razón social del comprador',
            'buyer_is_foreigner' => 'comprador extranjero',

            'total_amount_taxed' => 'monto total gravado',
            'total_taxes' => 'total impuestos',
            'total_itbis_retained' => 'total itbis retenido',
            'total_isr_retained' => 'total isr retenido',
            'total_discounts' => 'total descuentos',
            'total_surcharges' => 'total recargos',

            'lines' => 'líneas',
            'lines.*.type' => 'tipo de línea',
            'lines.*.tax_type' => 'tipo de impuesto',
            'lines.*.unit_price' => 'precio unitario',
            'lines.*.retention_type' => 'tipo de retención',
            'lines.*.amount_taxed' => 'monto gravado',
            'lines.*.taxes' => 'impuestos',
            'lines.*.amount' => 'monto',
            'lines.*.quantity' => 'cantidad',
            'lines.*.name' => 'nombre',
            'lines.*.itbis_amount_retained' => 'itbis retenido',
            'lines.*.isr_amount_retained' => 'isr retenido',

            'lines.*.total_discounts' => 'total descuentos (línea)',
            'lines.*.discounts_table' => 'tabla de descuentos (línea)',
            'lines.*.discounts_table.*.amount' => 'monto (descuento)',

            'lines.*.total_surcharges' => 'total recargos (línea)',
            'lines.*.surcharges_table' => 'tabla de recargos (línea)',
            'lines.*.surcharges_table.*.amount' => 'monto (recargo)',

            'modified_sequence_number' => 'número de secuencia modificado',
            'modified_date_release' => 'fecha de emisión modificada',
            'modification_code' => 'código de modificación',

            'signed_xml_base64' => 'xml firmado (base64)',
        ];
    }

    public function messages(): array
    {
        return [
            'buyer_is_foreigner.declined_if' => 'El tipo de identificación no acepta compradores extranjeros. Favor, cambie el tipo de identificación o de comprobante.',
        ];
    }
}
