<?php

namespace PlatinumPlace\DgiiXmlSigner\Application\Contracts;

use App\Repositories\CertRepository;
use DGII\Signer\DGIISigner;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\XmlSignerInterface;
use PlatinumPlace\DgiiXmlSigner\Application\DTOs\AnecfDTO;
use PlatinumPlace\DgiiXmlSigner\Application\DTOs\SignXmlDTO;

interface SignManagerInterface
{
    /**
     * @throws \Throwable
     */
    public function signAnecf(AnecfDTO $anecfDTO, SignXmlDTO $signXmlDTO): string;
}
