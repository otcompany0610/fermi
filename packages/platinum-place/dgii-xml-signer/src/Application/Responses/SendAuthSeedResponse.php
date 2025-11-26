<?php

namespace PlatinumPlace\DgiiXmlSigner\Application\Responses;

readonly class SendAuthSeedResponse
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $token,
        public string $expiresAt,
        public string $issuedAt,
    ) {
        //
    }
}
