<?php

namespace Application\DTOs;

readonly class DiscountDTO
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $type,
        public ?string $percentage = null,
        public string|float|null $amount = null,
    ) {
        //
    }
}
