<?php

namespace Modules\DgiiXmlSigner\Application\UseCases;

use Modules\DgiiXmlSigner\Application\Contracts\XmlSignerInterface;
use Modules\DgiiXmlSigner\Application\DTOs\CertificateSignerDTO;

class SignXmlUseCase
{
    /**
     * Create a new class instance.
     */
    public function __construct(protected XmlSignerInterface $xmlSigner)
    {
        //
    }

    public function execute(CertificateSignerDTO $certificateSignerDTO, string $xmlContent): string
    {
        return $this->xmlSigner->sign($signXmlDTO->certStore, $signXmlDTO->password, $xmlContent);
    }
}
