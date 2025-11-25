<?php

namespace Modules\Dgii\Application\UseCases;

use Modules\Dgii\Application\DTOs\EcfResponseDTO;
use Modules\Dgii\Infrastructure\Clients\DgiiApiClient;

class SendEcfUseCase
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected DgiiApiClient $client
    ) {
        //
    }

    public function handle(string $env, string $token, string $xmlPath): EcfResponseDTO
    {
        try {
            $response = $this->client->sendECF($env, $token, $xmlPath);
            $status = 0;
        } catch (\Exception $exception) {
            $status = 1;
            $response = ['error' => $exception->getMessage()];
        }

        return new EcfResponseDTO;
    }
}
