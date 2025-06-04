<?php

namespace App\Http\Requests\Invoice;

use App\Enums\InvoiceLineType;
use App\Enums\InvoiceType;
use App\Enums\ModificationCode;
use App\Enums\PaymentType;
use App\Enums\RetentionType;
use App\Enums\TaxType;
use App\Repositories\XmlRepository;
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
        return [
            'modification_code' => ['nullable', Rule::enum(ModificationCode::class)],
            'payment_type' => ['nullable', Rule::enum(PaymentType::class)],
            'date_release' => ['required', 'date'],
            'sequence_number' => [
                'required',
                'string',
                'max:13',
                function (string $attribute, mixed $value, \Closure $fail) {
                    $condition = app(XmlRepository::class)->validateSequenceNumber($value, $this->tenant);

                    if ($condition) {
                        $fail(__('Sequence consumed'));
                    }
                },
            ],
            'buyer_corporate_name' => ['nullable', 'string', 'max:150'],
            'buyer_identification' => ['nullable', 'string', 'min:9', 'max:11'],
            'buyer_is_foreigner' => ['nullable', 'boolean'],
            'sequence_due_date' => ['required', 'date'],
            'payment_deadline' => ['nullable', 'date', 'required_if:payment_type,' . PaymentType::credit->value],
            'total_amount_taxed' => ['required', 'numeric', 'min:0'],
            'total_taxes' => ['required', 'numeric', 'min:0'],
            'total_amount' => ['required', 'numeric', 'min:0'],
            'modified_sequence_number' => ['nullable', 'string', 'max:13'],
            'modified_date_release' => ['nullable', 'date'],
            'total_itbis_retained' => ['nullable', 'numeric', 'min:0'],
            'total_isr_retained' => ['nullable', 'numeric', 'min:0'],
            'total_discounts' => ['nullable', 'numeric', 'min:0'],
            'total_surcharges' => ['nullable', 'numeric', 'min:0'],

            'lines' => ['array', 'required', 'max:200'],
            'lines.*.type' => [
                'required',
                Rule::enum(InvoiceLineType::class),
                function (string $attribute, mixed $value, \Closure $fail) {
                    $sequenceNumber = $this->input('sequence_number');

                    $condition = $sequenceNumber &&
                        str_starts_with($sequenceNumber, 'E' . InvoiceType::electronicForeignPayments->value);

                    if ($condition && $value !== InvoiceLineType::service->value) {
                        $fail('Los comprobantes tipo 47 solo permiten indicador de bien o servicio como servicio (2).');
                    }
                },
            ],
            'lines.*.tax_type' => [
                'required',
                Rule::enum(TaxType::class),
                function (string $attribute, mixed $value, \Closure $fail) {
                    $sequenceNumber = $this->input('sequence_number');

                    $condition = $sequenceNumber &&
                        str_starts_with($sequenceNumber, 'E' . InvoiceType::minorExpense->value);

                    if ($condition && $value === TaxType::exempt->value) {
                        $fail('Los comprobantes tipo 43 solo permiten impuesto exento (0).');;
                    }
                }
            ],
            'lines.*.retention_type' => ['nullable', Rule::enum(RetentionType::class)],
            'lines.*.amount_taxed' => ['required', 'numeric', 'min:0'],
            'lines.*.taxes' => ['nullable', 'numeric', 'min:0'],
            'lines.*.amount' => ['required', 'numeric', 'min:0'],
            'lines.*.quantity' => ['required', 'integer', 'min:1'],
            'lines.*.name' => ['required', 'string', 'max:80'],
            'lines.*.itbis_amount_retained' => ['nullable', 'numeric', 'min:0'],
            'lines.*.isr_amount_retained' => ['nullable', 'numeric', 'min:0'],

            'lines.*.total_discounts' => ['nullable', 'numeric', 'min:0'],
            'lines.*.total_surcharges' => ['nullable', 'numeric', 'min:0'],

            'lines.*.discounts_table' => ['nullable', 'array'],
            'lines.*.discounts_table.*.amount' => ['required_with:discounts_table', 'numeric'],

            'lines.*.surcharges_table' => ['nullable', 'array'],
            'lines.*.surcharges_table.*.amount' => ['required_with:surcharges_table', 'numeric'],

            'lines.*.unit_price' => ['required', 'numeric', 'min:0'],

            'signed_xml_source_base64' => ['nullable', 'string'],
            'signed_xml_base64' => ['nullable', 'string'],
        ];
    }
}
