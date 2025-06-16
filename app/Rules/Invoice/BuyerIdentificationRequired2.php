<?php

namespace App\Rules\Invoice;

use App\Enums\InvoiceType;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class BuyerIdentificationRequired2 implements ValidationRule
{
    public function __construct(protected string $sequenceNumber, protected ?float $totalAmount = 0) {}

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $type = InvoiceType::getTypeFromSequenceNumber($this->sequenceNumber);

        $condition1 = ! $value;
        $condition2 = $type === InvoiceType::consumeInvoice->value;
        $condition3 = $this->totalAmount >= config('dgii.rules.fc_limit');

        if ($condition1 && $condition2 && $condition3) {
            $fail('El campo es requerido cuando el e-CF es tipo 32 y el monto total es ≥ DOP$250,000.00');
        }
    }
}
