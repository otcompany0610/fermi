<?php

namespace Application\DTOs;

readonly class CertP12DTO
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $certContent,
        public string $certPassword,
    ) {
        //
    }
}
