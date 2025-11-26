<?php

namespace PlatinumPlace\DgiiXmlSigner\Application\DTOs;

use PlatinumPlace\DgiiXmlSigner\Application\Collections\CancellationCollection;

readonly class SenderProfileDTO
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $identification,
        public string $environment,
    ) {
        //
    }
}
