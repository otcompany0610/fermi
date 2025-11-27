<?php

namespace Modules\DgiiXmlSigner\Application\DTOs;

use Modules\DgiiXmlSigner\Application\Collections\CancellationCollection;

readonly class AnecfDTO
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $senderIdentification,
        public CancellationCollection $cancellations,
    ) {
        //
    }
}
