<?php

namespace App\Rules\InvoiceLine;

use App\Enums\InvoiceLineType;
use App\Enums\InvoiceType;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ServiceType implements ValidationRule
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
        $type = InvoiceType::getTypeFromSequenceNumber($this->sequenceNumber);

        $condition1 = $value !== InvoiceLineType::service->value;
        $condition2 = $type === InvoiceType::electronicForeignPayments->value;

        if ($condition1 && $condition2) {
            $fail('Los comprobantes tipo 47 solo permiten indicador de bien o servicio como servicio (2).');
        }
    }
}
