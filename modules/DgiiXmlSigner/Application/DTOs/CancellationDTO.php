<?php

namespace Modules\DgiiXmlSigner\Application\DTOs;

use Modules\DgiiXmlSigner\Application\Collections\SequenceRangeCollection;

readonly class CancellationDTO
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $type,
        public float $quantity,
        public SequenceRangeCollection $sequenceRanges,
    ) {
        //
    }
}
