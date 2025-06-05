<?php

namespace App\Rules\Invoice;

use App\Enums\InvoiceType;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class PaymentTypeRequired implements ValidationRule
{
    public function __construct(protected string $sequenceNumber)
    {
    }

    /**
     * Run the validation rule.
     *
     * @param \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $condition1 = !$value;

        $condition2 = !(
            str_starts_with($this->sequenceNumber, 'E' . InvoiceType::minorExpense->value) ||
            str_starts_with($this->sequenceNumber, 'E' . InvoiceType::electronicForeignPayments->value)
        );

        if ($condition1 && $condition2) {
            $fail(__('validation.required', ['attribute' => $attribute]));
        }
    }
}
