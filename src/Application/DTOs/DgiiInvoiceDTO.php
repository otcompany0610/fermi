<?php

namespace Application\DTOs;

readonly class DgiiInvoiceDTO
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public array $request,
        public ?string $companyId = null,
        public ?string $certId = null,
    ) {
        //
    }
}
