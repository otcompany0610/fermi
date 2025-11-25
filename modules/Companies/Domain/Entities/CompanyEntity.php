<?php

namespace Modules\Companies\Domain\Entities;

class CompanyEntity
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public ?int $id,
        public string $identification,
        public string $corporateName,
        public string $address,
    ) {
        //
    }
}
