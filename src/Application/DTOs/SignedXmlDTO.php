<?php

namespace Application\DTOs;

readonly class SignedXmlDTO
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $signedXml,
        public string $signedXmlPath,
        public ?string $securityCode = null,
        public ?string $signatureDate = null,
        public ?string $integralSignedXml = null,
        public ?string $integralSignedXmlPath = null,
    ) {
        //
    }
}
