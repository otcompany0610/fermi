<?php

namespace PlatinumPlace\DgiiXmlSigner\Application\UseCases;

use App\Repositories\CertRepository;
use DGII\Signer\DGIISigner;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\XmlRendererInterface;
use PlatinumPlace\DgiiXmlSigner\Application\DTOs\AnecfDTO;
use PlatinumPlace\DgiiXmlSigner\Application\DTOs\SignXmlDTO;
use PlatinumPlace\DgiiXmlSigner\Application\Assemblers\AnecfXmlAssembler;

class GenerateAnecfXmlUseCase
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected AnecfXmlAssembler    $anecfXmlAssembler,
        protected XmlRendererInterface $xmlRenderer
    )
    {
        //
    }

    /**
     * @throws \Throwable
     */
    public function execute(AnecfDTO $anecfDTO): ?string
    {
        $data = $this->anecfXmlAssembler->execute($anecfDTO);

        return $this->xmlRenderer->render('dgii-xml-signer::anecf', $data);
    }
}
