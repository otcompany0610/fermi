<?php

namespace Modules\Dgii\Application\DTOs;

readonly class DiscountDTO
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string|float $amount,
    )
    {
        //
    }
}
