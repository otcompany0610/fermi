<?php

namespace Modules\DgiiXmlSigner\Application\Contracts;

use Modules\DgiiXmlSigner\Application\DTOs\CertificateSignerDTO;
use Modules\DgiiXmlSigner\Application\DTOs\SenderProfileDTO;

interface DgiiApiInterface
{
    public function fetchAccessToken(SenderProfileDTO $senderProfileDTO, CertificateSignerDTO $certificateSignerDTO): string;
}
