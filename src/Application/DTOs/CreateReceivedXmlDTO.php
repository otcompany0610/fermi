<?php

namespace Application\DTOs;

readonly class CreateReceivedXmlDTO
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public int $companyId,
        public int $senderId,
        public int $buyerId,
        public string $filename,
        public string $xmlContent,
        public ?string $sequenceNumber = null,
        public ?string $securityCode = null,
        public ?string $signatureDate = null,
    ) {
        //
    }
}
