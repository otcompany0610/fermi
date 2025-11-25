<?php

namespace Modules\ReceivedXml\Application\DTOs;

readonly class CreateReceivedXmlDTO
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string|int $companyId,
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
