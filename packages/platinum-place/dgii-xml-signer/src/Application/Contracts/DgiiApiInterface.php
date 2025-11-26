<?php

namespace PlatinumPlace\DgiiXmlSigner\Application\Contracts;

use PlatinumPlace\DgiiXmlSigner\Application\DTOs\SenderProfileDTO;
use PlatinumPlace\DgiiXmlSigner\Application\DTOs\SignXmlDTO;

interface DgiiApiInterface
{
    public function fetchAccessToken(SenderProfileDTO $senderProfileDTO, SignXmlDTO $signXmlDTO): string;
}
