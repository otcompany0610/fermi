<?php

namespace PlatinumPlace\DgiiXmlSigner\Application\Contracts;

use PlatinumPlace\DgiiXmlSigner\Application\DTOs\AnecfDTO;
use PlatinumPlace\DgiiXmlSigner\Application\DTOs\CertificateSignerDTO;
use Throwable;

interface SignManagerInterface
{
    /**
     * @throws Throwable
     */
    public function signXml(CertificateSignerDTO $certificateSignerDTO, string $xmlContent): string;

    /**
     * @throws Throwable
     */
    public function signAnecf(AnecfDTO $anecfDTO, CertificateSignerDTO $certificateSignerDTO): string;
}
