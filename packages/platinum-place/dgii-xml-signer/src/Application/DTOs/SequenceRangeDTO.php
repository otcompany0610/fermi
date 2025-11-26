<?php

namespace PlatinumPlace\DgiiXmlSigner\Application\DTOs;

readonly class SequenceRangeDTO
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $from,
        public string $to,
    )
    {
        //
    }
}
