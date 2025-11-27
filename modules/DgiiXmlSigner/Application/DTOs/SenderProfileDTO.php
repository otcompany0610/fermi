<?php

namespace Modules\DgiiXmlSigner\Application\DTOs;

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
