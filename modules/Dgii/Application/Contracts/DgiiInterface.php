<?php

namespace Modules\Dgii\Application\Contracts;

use Modules\Dgii\Application\DTOs\EcfResponseDTO;

interface DgiiInterface
{
    public function sendEcf(string $env, string $token, string $xmlPath):EcfResponseDTO;
}
