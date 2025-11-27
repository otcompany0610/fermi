<?php

namespace Modules\DgiiXmlSigner\Application\Contracts;

use Modules\DgiiXmlSigner\Application\DTOs\AnecfDTO;
use Modules\DgiiXmlSigner\Application\DTOs\CertificateSignerDTO;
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
