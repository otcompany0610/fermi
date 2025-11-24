<?php

namespace Modules\Customers\Domain\Entities;

use Modules\Customers\Domain\Enums\CustomerTypeEnum;

class CustomerEntity
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public ?int $id,
        public string $identification,
        public string $name,
        public string $address,
        public CustomerTypeEnum $type,
        public bool $isForeigner = false,
    ) {
        //
    }
}
