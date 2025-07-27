<?php

namespace App\DTOs;

use App\Enums\TaxType;

class MinorExpenseLine
{
    public string $billingIndicator;

    public string $name;

    public string $goodsOrServicesIndicator;

    public float $quantity;

    public float $unitPrice;

    public float $amount;

    public function __construct()
    {
        $this->billingIndicator = TaxType::exempt->value;
    }
}
