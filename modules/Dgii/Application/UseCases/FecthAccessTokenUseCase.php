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
use Modules\Dgii\Infrastructure\Clients\DgiiApiClient;
use phpseclib3\File\ASN1\Maps\ORAddress;

class FecthAccessTokenUseCase
{
    /**
     * Create a new class instance.
     */
    public function __construct(protected DgiiApiClient $client)
    {
        //
    }

    /**
     * @throws RequestException
     * @throws ConnectionException
     */
    public function fetchAccessToken(string $tenant, string $env): string
    {
        if (Cache::has($tenant . '_dgii_access_token')) {
            return Cache::get($tenant . '_dgii_access_token');
        }

        $xmlContent = $this->client->fetchAuthSeed($env);
        $filename = Str::random(10) . '.xml';



        $xmlPath = 'companies/' . $tenant . '/xmls/dgii-tokens/' . $filename;
        \Storage::put($xmlPath, $xmlContent);

        $response = $this->client->sendAuthSeed($env, $xmlPath);

        Cache::put($tenant . '_dgii_access_token', $response['token'], 1800);

        return $response['token'];
    }
}
