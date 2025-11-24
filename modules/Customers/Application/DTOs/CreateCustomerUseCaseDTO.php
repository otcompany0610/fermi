<?php

namespace Modules\Customers\Application\DTOs;

readonly class CreateCustomerUseCaseDTO
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $identification,
        public string $name,
        public int $type,
        public ?string $address = null,
        public bool $isForeigner = false,
    ) {
        //
    }
}
