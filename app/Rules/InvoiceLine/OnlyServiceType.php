<?php

namespace App\Rules\InvoiceLine;

use App\Enums\InvoiceLineType;
use App\Enums\InvoiceType;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class OnlyServiceType implements ValidationRule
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
        $condition = $this->sequenceNumber &&
            str_starts_with($this->sequenceNumber, 'E' . InvoiceType::electronicForeignPayments->value);

        if ($condition && $value !== InvoiceLineType::service->value) {
            $fail('Los comprobantes tipo 47 solo permiten indicador de bien o servicio como servicio (2).');
        }
    }
}
