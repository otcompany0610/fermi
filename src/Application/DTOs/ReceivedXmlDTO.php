<?php

namespace Application\DTOs;

readonly class ReceivedXmlDTO
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public int $companyId,
        public int $senderId,
        public int $buyerId,
        public string $signedXmlPath,
        public ?string $sequenceNumber = null,
        public ?string $securityCode = null,
        public ?string $signatureDate = null,
        public ?string $integralSignedXml = null,
        public ?string $integralSignedXmlPath = null,
    ) {
        //
    }
}
