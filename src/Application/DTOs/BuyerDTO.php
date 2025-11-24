<?php

namespace Application\DTOs;

readonly class BuyerDTO
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $identification,
        public string $corporateName,
        public ?string $address = null,
        public bool $isForeigner = false,
    ) {
        //
    }
}
