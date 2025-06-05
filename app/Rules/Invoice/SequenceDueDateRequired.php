<?php

namespace App\Rules\Invoice;

use App\Enums\InvoiceType;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class SequenceDueDateRequired implements ValidationRule
{
    public function __construct(protected ?string $sequenceNumber = null)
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

        $condition2 = $this->sequenceNumber &&
            str_starts_with($this->sequenceNumber, 'E' . InvoiceType::consumeInvoice->value) ||
            str_starts_with($this->sequenceNumber, 'E' . InvoiceType::creditNote->value);

        if ($condition1 && !$condition2) {
            $fail(__('validation.required', ['attribute' => $attribute]));
        }
    }
}
