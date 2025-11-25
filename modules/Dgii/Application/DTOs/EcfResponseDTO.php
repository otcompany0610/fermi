<?php

namespace Modules\Dgii\Application\DTOs;

readonly class EcfResponseDTO
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $identification,
        public string $name,
        public int $type,
        public ?string $address = null,
        public bool $isForeigner = false,
    ) {
        //
    }
}
