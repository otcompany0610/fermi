<?php

namespace PlatinumPlace\DgiiXmlSigner\Application\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\CacheManagerInterface;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\DgiiApiInterface;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\ElectronicBillingApiInterface;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\FileStorageInterface;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\SignManagerInterface;
use PlatinumPlace\DgiiXmlSigner\Application\DTOs\SenderProfileDTO;
use PlatinumPlace\DgiiXmlSigner\Application\DTOs\CertificateSignerDTO;
use Throwable;

class DgiiApiService implements DgiiApiInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected ElectronicBillingApiInterface $electronicBillingApi,
        protected SignManagerInterface          $signManager,
        protected FileStorageInterface          $fileStorage,
        protected CacheManagerInterface         $cacheManager,
    )
    {
        //
    }

    /**
     * @throws RequestException
     * @throws Throwable
     * @throws ConnectionException
     */
    public function fetchAccessToken(SenderProfileDTO $senderProfileDTO, CertificateSignerDTO $signXmlDTO): string
    {
        if ($this->cacheManager->has("{$senderProfileDTO->identification}_dgii_access_token")) {
            return $this->cacheManager->get("{$senderProfileDTO->identification}_dgii_access_token");
        }

        $xml = $this->electronicBillingApi->fetchAuthSeed($senderProfileDTO->environment);
        $signedXml = $this->signManager->signXml($signXmlDTO, $xml);

        $xmlPath = 'dgii/senders/' . $senderProfileDTO->environment . '/tokens/' . \Str::uuid() . '.xml';
        $this->fileStorage->saveFile($xmlPath, $signedXml);

        $response = $this->electronicBillingApi->sendAuthSeed($senderProfileDTO->environment, $xmlPath);

        $this->cacheManager->put("{$senderProfileDTO->identification}_dgii_access_token", $response->token, 1800/** 3600 */);

        return $response->token;
    }

    public function ()
    {

    }
}
