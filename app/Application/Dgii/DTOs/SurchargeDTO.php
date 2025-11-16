<?php

namespace App\Application\Dgii\DTOs;

 readonly class SurchargeDTO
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
