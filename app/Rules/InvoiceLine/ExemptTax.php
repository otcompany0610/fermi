<?php

namespace App\Rules\InvoiceLine;

use App\Enums\InvoiceLineType;
use App\Enums\InvoiceType;
use App\Enums\TaxType;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ExemptTax implements ValidationRule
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

        $condition1 = $value !== TaxType::exempt->value;
        $condition2 = $type === InvoiceType::minorExpense->value;

        if ($condition1 && $condition2) {
            $fail('Los comprobantes tipo 43 solo permiten impuesto exento (0).');
        }
    }
}
