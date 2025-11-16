<?php

namespace App\Application\Dgii\DTOs;

use App\Application\Dgii\Collections\DiscountCollection;
use App\Application\Dgii\Collections\SurchargeDTOCollection;
use Illuminate\Support\Collection;

readonly class InvoiceLineDTO
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string  $name,
        public string  $type,
        public string  $taxType,
        public string|float   $unitPrice,
        public string|float   $amountTaxed,
        public string|float   $taxes,
        public string|float   $amount,
        public string|int     $quantity,

        public ?string $retentionType = null,
        public string|float|null  $itbisAmountRetained = null,
        public string|float|null  $isrAmountRetained = null,

        public string|float|null  $totalDiscounts = null,
        public ?DiscountCollection  $discountsTable = null,

        public string|float|null  $totalSurcharges = null,
        public ?SurchargeDTOCollection  $surchargesTable = null
    )
    {
        //
    }
}
