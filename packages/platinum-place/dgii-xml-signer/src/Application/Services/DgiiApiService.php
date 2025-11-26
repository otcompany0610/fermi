<?php

namespace PlatinumPlace\DgiiXmlSigner\Application\Services;

use App\Repositories\CertRepository;
use DGII\Signer\DGIISigner;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\ElectronicBillingApiInterface;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\FileStorageInterface;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\SignManagerInterface;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\ViewRendererInterface;
use PlatinumPlace\DgiiXmlSigner\Application\DTOs\AnecfDTO;
use PlatinumPlace\DgiiXmlSigner\Application\DTOs\SignXmlDTO;
use PlatinumPlace\DgiiXmlSigner\Application\Assemblers\AnecfXmlAssembler;
use Throwable;

class DgiiApiService
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected ElectronicBillingApiInterface $electronicBillingApi,
        protected SignManagerInterface          $signManager,
        protected FileStorageInterface $fileStorage,
    )
    {
        //
    }

    /**
     * @throws RequestException
     * @throws Throwable
     * @throws ConnectionException
     */
    public function fetchAccessToken(string $env, string $xmlPath, SignXmlDTO $signXmlDTO)
    {
        $xml = $this->electronicBillingApi->fetchAuthSeed($env);
        $signedXml = $this->signManager->signXml($signXmlDTO, $xml);

        $this->fileStorage->saveFile($xmlPath, $signedXml);

        $response = $this->electronicBillingApi->sendAuthSeed($env, $xmlPath);

        dd($response);
    }
}
