<?php

namespace PlatinumPlace\DgiiXmlSigner\Application\UseCases;

use PlatinumPlace\DgiiXmlSigner\Application\Assemblers\AnecfXmlAssembler;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\ViewRendererInterface;
use PlatinumPlace\DgiiXmlSigner\Application\DTOs\AnecfDTO;

class GenerateAnecfXmlUseCase
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected AnecfXmlAssembler $anecfXmlAssembler,
        protected ViewRendererInterface $xmlRenderer
    ) {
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
