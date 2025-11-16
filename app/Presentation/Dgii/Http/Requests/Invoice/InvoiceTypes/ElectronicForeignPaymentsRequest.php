<?php

namespace App\Presentation\Dgii\Http\Requests\Invoice\InvoiceTypes;

use App\Enums\InvoiceLineType;
use App\Enums\PaymentType;
use App\Enums\RetentionType;
use App\Enums\TaxType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ElectronicForeignPaymentsRequest extends FormRequest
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

            'payment_type' => ['nullable', Rule::enum(PaymentType::class)],
            'payment_deadline' => ['required_if:payment_type,' . PaymentType::credit->value, 'date_format:d-m-Y,Y-m-d'],

            'total_amount_taxed' => ['required', 'numeric', 'min:0'],
            'total_amount' => ['required', 'numeric', 'min:0'],

            'total_isr_retained' => ['required', 'numeric', 'min:0'],

            'total_discounts' => ['nullable', 'numeric', 'min:0'],
            'total_surcharges' => ['nullable', 'numeric', 'min:0'],

            'lines.*.name' => ['required', 'string', 'max:80'],
            'lines.*.type' => ['required', Rule::enum(InvoiceLineType::class)],
            'lines.*.tax_type' => ['required', Rule::enum(TaxType::class)],
            'lines.*.unit_price' => ['required', 'numeric', 'min:0'],
            'lines.*.amount_taxed' => ['required', 'numeric', 'min:0'],
            'lines.*.amount' => ['required', 'numeric', 'min:0'],
            'lines.*.quantity' => ['required', 'integer', 'min:1'],

            'lines.*.retention_type' => ['required', Rule::enum(RetentionType::class)],
            'lines.*.isr_amount_retained'   => ['required', 'numeric', 'min:0'],
        ];
    }
}
