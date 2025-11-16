<?php

namespace App\Presentation\Dgii\Http\Requests\Invoice\InvoiceTypes;

use App\Enums\InvoiceLineType;
use App\Enums\ModificationCode;
use App\Enums\PaymentType;
use App\Enums\RetentionType;
use App\Enums\TaxType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DebitNoteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'sequence_due_date' => ['required', 'date_format:d-m-Y,Y-m-d', 'after:date_release', 'max:10'],

            'payment_type' => ['required', Rule::enum(PaymentType::class)],
            'payment_deadline' => ['required_if:payment_type,' . PaymentType::credit->value, 'date_format:d-m-Y,Y-m-d'],

            'buyer_identification' => ['required', 'string', 'min:9', 'max:11'],
            'buyer_is_foreigner' => ['nullable', 'boolean'],
            'buyer_corporate_name' => ['required', 'string', 'max:150'],

            'total_amount_taxed' => ['required', 'numeric', 'min:0'],
            'total_taxes' => ['required', 'numeric', 'min:0'],
            'total_amount' => ['required', 'numeric', 'min:0'],

            'total_itbis_retained' => ['nullable', 'numeric', 'min:0'],
            'total_isr_retained' => ['nullable', 'numeric', 'min:0'],

            'total_discounts' => ['nullable', 'numeric', 'min:0'],
            'total_surcharges' => ['nullable', 'numeric', 'min:0'],

            'lines.*.name' => ['required', 'string', 'max:80'],
            'lines.*.type' => ['required', Rule::enum(InvoiceLineType::class)],
            'lines.*.tax_type' => ['required', Rule::enum(TaxType::class)],
            'lines.*.unit_price' => ['required', 'numeric', 'min:0'],
            'lines.*.amount_taxed' => ['required', 'numeric', 'min:0'],
            'lines.*.taxes' => ['required', 'numeric', 'min:0'],
            'lines.*.amount' => ['required', 'numeric', 'min:0'],
            'lines.*.quantity' => ['required', 'integer', 'min:1'],

            'lines.*.retention_type' => ['nullable', Rule::enum(RetentionType::class)],
            'lines.*.itbis_amount_retained' => ['required_with:lines.*.retention_type', 'numeric', 'min:0'],
            'lines.*.isr_amount_retained'   => ['required_with:lines.*.retention_type', 'numeric', 'min:0'],

            'lines.*.total_discounts' => ['nullable', 'numeric', 'min:0'],
            'lines.*.discounts_table' => ['nullable', 'array'],
            'lines.*.discounts_table.*.amount' => ['required_with:discounts_table', 'numeric'],

            'lines.*.total_surcharges' => ['nullable', 'numeric', 'min:0'],
            'lines.*.surcharges_table' => ['nullable', 'array'],
            'lines.*.surcharges_table.*.amount' => ['required_with:surcharges_table', 'numeric'],

            'modified_sequence_number' => ['required', 'string', 'min:11', 'max:13'],
            'modified_date_release' => ['required', 'date_format:d-m-Y,Y-m-d'],
            'modification_code' => ['required', Rule::in([ModificationCode::amountCorrection->value, ModificationCode::textCorrection->value, ModificationCode::referencingConsume->value])],
        ];
    }
}
