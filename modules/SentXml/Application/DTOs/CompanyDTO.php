<?php

namespace Modules\SentXml\Application\DTOs;

class CompanyDTO
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $identification,
        public string $corporateName,
        public string $address,
    ) {
        //
    }
}
