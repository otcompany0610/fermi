<?php

namespace PlatinumPlace\DgiiXmlSigner\Application\UseCases;

use PlatinumPlace\DgiiXmlSigner\Application\Contracts\XmlSignerInterface;
use PlatinumPlace\DgiiXmlSigner\Application\DTOs\CertificateSignerDTO;

class SignXmlUseCase
{
    /**
     * Create a new class instance.
     */
    public function __construct(protected XmlSignerInterface $xmlSigner)
    {
        //
    }

    public function execute(CertificateSignerDTO $signXmlDTO, string $xmlContent): string
    {
        return $this->xmlSigner->sign($signXmlDTO->certStore, $signXmlDTO->password, $xmlContent);
    }
}
