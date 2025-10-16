<?php

namespace App\Http\Requests\Invoice;

use App\Enums\InvoiceLineType;
use App\Enums\InvoiceType;
use App\Enums\ModificationCode;
use App\Enums\PaymentType;
use App\Enums\RetentionType;
use App\Enums\TaxType;
use App\Rules\Invoice\SequenceConsumed;
use App\Rules\InvoiceLine\ExemptTax;
use App\Rules\InvoiceLine\ServiceType;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            'sequence_number' => ['required', 'string', 'size:13', new SequenceConsumed($this->tenant)],
            'total_amount' => ['required', 'numeric', 'min:0'],
            'date_release' => ['required', 'date'],
            'lines' => ['array', 'required', 'max:200'],
        ];

        $sequenceNumberType = InvoiceType::getTypeFromSequenceNumber($this->get('sequence_number'));
        $total = $this->get('total_amount');

        $invoiceRules = match ($sequenceNumberType) {
            InvoiceType::fiscalInvoice->value => new FiscalInvoiceRequest()->rules(),
        };

        return array_merge($rules, $invoiceRules);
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
            'buyer_is_foreigner.declined' => 'El tipo de comprobante no acepta compradores extranjeros.',
        ];
    }
}
