<?php

namespace Application\DTOs;

readonly class SignedXmlDTO
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $signedXml,
        public ?string $integralSignedXml = null,
    ) {
        //
    }
}
