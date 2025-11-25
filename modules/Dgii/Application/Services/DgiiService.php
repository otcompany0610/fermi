<?php

namespace Modules\Dgii\Application\Services;

use Modules\Dgii\Application\Contracts\DgiiInterface;
use Modules\Dgii\Application\DTOs\EcfResponseDTO;
use Modules\Dgii\Application\UseCases\SendEcfUseCase;

class DgiiService implements DgiiInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected SendEcfUseCase $sendEcfUseCase,
    ) {
        //
    }

    public function sendEcf(string $env, string $xmlPath, ?string $token = null): EcfResponseDTO
    {
        return $this->sendEcfUseCase->handle($env, $token, $xmlPath);
    }
}
