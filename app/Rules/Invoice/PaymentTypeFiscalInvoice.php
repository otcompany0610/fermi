<?php

namespace App\Rules\Invoice;

use App\Enums\InvoiceType;
use App\Enums\PaymentType;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class PaymentTypeFiscalInvoice implements ValidationRule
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

        $condition1 = $value;
        $condition2 = $value === PaymentType::free->value;
        $condition3 = $type === InvoiceType::fiscalInvoice->value;

        if ($condition1 && $condition2 && $condition3) {
            $fail('Las facturas por entrega gratuita (código 3), no son válidas para crédito fiscal.');
        }
    }
}
