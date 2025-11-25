<?php

namespace Modules\ReceivedXml\Domain\Entities;

class ReceivedXmlEntity
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public ?int $id,
        public string|int $companyId,
        public int $senderId,
        public int $buyerId,
        public string $xmlPath,
        public ?string $sequenceNumber = null,
        public ?string $securityCode = null,
        public ?string $signatureDate = null,
    ) {
        //
    }
}
