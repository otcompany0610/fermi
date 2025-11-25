<?php

namespace Modules\Dgii\Application\Services;

use DGII\API\DGIIClient;
use DGII\API\Env;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\Dgii\Application\Contracts\DgiiInterface;
use Modules\Dgii\Application\DTOs\EcfResponseDTO;
use Modules\Dgii\Application\UseCases\SendEcfUseCase;
use Modules\Dgii\Infrastructure\Clients\DgiiApiClient;
use phpseclib3\File\ASN1\Maps\ORAddress;

class DgiiService implements DgiiInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected SendEcfUseCase $sendEcfUseCase,
    )
    {
        //
    }

    public function sendEcf(string $env, string $xmlPath, ?string $token = null): EcfResponseDTO
    {
        return $this->sendEcfUseCase->handle($env, $token, $xmlPath);
    }
}
