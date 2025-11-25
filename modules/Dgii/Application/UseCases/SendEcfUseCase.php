<?php

namespace Modules\Dgii\Application\UseCases;

use DGII\API\DGIIClient;
use DGII\API\Env;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\Dgii\Application\DTOs\EcfResponseDTO;
use Modules\Dgii\Infrastructure\Clients\DgiiApiClient;
use phpseclib3\File\ASN1\Maps\ORAddress;

class SendEcfUseCase
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected DgiiApiClient $client
    )
    {
        //
    }

    public function handle(string $env, string $token, string $xmlPath):EcfResponseDTO
    {
        try {
            $response = $this->client->sendECF( $env,  $token,  $xmlPath);
            $status = 0;
        } catch (\Exception $exception) {
            $status = 1;
            $response = ['error' => $exception->getMessage()];
        }

        return new EcfResponseDTO(

        );
    }
}
