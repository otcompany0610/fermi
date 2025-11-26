<?php

namespace PlatinumPlace\DgiiXmlSigner\Application\DTOs;

use PlatinumPlace\DgiiXmlSigner\Application\Collections\CancellationCollection;

readonly class AnecfDTO
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $senderIdentification,
        public CancellationCollection $cancellations,
    )
    {
        //
    }
}
