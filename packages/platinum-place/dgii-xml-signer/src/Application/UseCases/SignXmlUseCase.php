<?php

namespace PlatinumPlace\DgiiXmlSigner\Application\UseCases;

use App\Repositories\CertRepository;
use DGII\Signer\DGIISigner;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\XmlSignerInterface;
use PlatinumPlace\DgiiXmlSigner\Application\DTOs\AnecfDTO;
use PlatinumPlace\DgiiXmlSigner\Application\DTOs\SignXmlDTO;

class SignXmlUseCase
{
    /**
     * Create a new class instance.
     */
    public function __construct(protected XmlSignerInterface $xmlSigner)
    {
        //
    }

    public function execute(SignXmlDTO $signXmlDTO, string $xmlContent): string
    {
        return $this->xmlSigner->sign($signXmlDTO->certStore, $signXmlDTO->password, $xmlContent);
    }
}
