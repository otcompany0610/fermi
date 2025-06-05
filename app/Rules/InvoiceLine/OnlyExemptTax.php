<?php

namespace App\Rules\InvoiceLine;

use App\Enums\InvoiceType;
use App\Enums\TaxType;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class OnlyExemptTax implements ValidationRule
{
    public function __construct(protected ?string $sequenceNumber = null)
    {
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $condition = $this->sequenceNumber &&
            str_starts_with($this->sequenceNumber, 'E' . InvoiceType::minorExpense->value);

        if ($condition && $value !== TaxType::exempt->value) {
            $fail('Los comprobantes tipo 43 solo permiten impuesto exento (0).');;
        }
    }
}
