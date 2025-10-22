<?php

namespace PlatinumPlace\DgiiXmlSigner\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use PlatinumPlace\DgiiXmlSigner\Adapters\DgiiAdapter;
use PlatinumPlace\DgiiXmlSigner\Helpers\SignManager;

class DgiiService
{
    /**
     * Create a new class instance.
     */
    public function __construct(protected DgiiAdapter $adapter, protected SignManagerService $signManagerService)
    {
        //
    }

    /**
     * @throws RequestException
     * @throws ConnectionException
     * @throws \Exception
     */
    protected function fetchAccessToken(string $env, string $certContent, string $certPassword)
    {
        if (Cache::has('dgii_access_token')) {
            return Cache::get('dgii_access_token');
        }

        $seed = $this->adapter->fetchAuthSeed($env);

        $signedSeedPath = 'dgii/xml/' . now()->timestamp . '.xml';
        $signedSeed = $this->signManagerService->signXml($certContent, $certPassword, $seed);

        \Storage::put($signedSeedPath, $signedSeed);

        $response = $this->adapter->postAuthSeed($env, $signedSeedPath);

        Cache::put('zoho_access_token', $response['token'], 1800/** 30 minutes */);

        return $response['token'];
    }
}
