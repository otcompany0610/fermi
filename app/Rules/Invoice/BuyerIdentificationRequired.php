<?php

namespace App\Rules\Invoice;

use App\Enums\InvoiceType;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class BuyerIdentificationRequired implements ValidationRule
{
    public function __construct(protected string $sequenceNumber) {}

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $type = InvoiceType::getTypeFromSequenceNumber($this->sequenceNumber);

        $condition1 = ! $value;
        $condition2 = ! in_array($type, [
            InvoiceType::fiscalInvoice->value,
            InvoiceType::electronicPurchases->value,
            InvoiceType::electronicGovernment->value,
        ]);

        if ($condition1 && $condition2) {
            $fail(__('validation.required', ['attribute' => $attribute]));
        }
    }
}
