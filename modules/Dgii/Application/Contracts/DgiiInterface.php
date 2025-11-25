<?php

namespace Modules\Dgii\Application\Contracts;

use Modules\Dgii\Application\DTOs\EcfResponseDTO;

interface DgiiInterface
{
    public function sendEcf(string $env, string $xmlPath, ?string $token = null): EcfResponseDTO;
}
