<?php

namespace PlatinumPlace\DgiiXmlSigner\Application\Contracts;

use PlatinumPlace\DgiiXmlSigner\Application\DTOs\SenderProfileDTO;
use PlatinumPlace\DgiiXmlSigner\Application\DTOs\CertificateSignerDTO;

interface DgiiApiInterface
{
    public function fetchAccessToken(SenderProfileDTO $senderProfileDTO, CertificateSignerDTO $signXmlDTO): string;
}
