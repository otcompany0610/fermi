<?php

namespace PlatinumPlace\DgiiXmlSigner\Application\DTOs;

readonly class CertificateSignerDTO
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $certStore,
        public string $password,
    ) {
        //
    }
}
