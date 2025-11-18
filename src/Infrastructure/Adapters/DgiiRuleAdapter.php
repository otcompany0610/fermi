<?php

namespace Infrastructure\Adapters;

use Domain\Enums\InvoiceTypeEnum;

class DgiiRuleAdapter
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function getType(string $sequenceNumber): int
    {
        return (int) substr($sequenceNumber, 1, 2);
    }

    public function isRfce(string $sequenceNumber, string|float $totalAmount): bool
    {
        return $this->getType($sequenceNumber) === InvoiceTypeEnum::CONSUME_INVOICE->value &&
            $totalAmount <= config('dgii.rules.fc_limit');
    }
}
