<?php

namespace Modules\DgiiXmlSigner\Application\UseCases;

use Modules\Common\Application\Contracts\ViewRendererInterface;
use Modules\DgiiXmlSigner\Application\Assemblers\AnecfXmlAssembler;
use Modules\DgiiXmlSigner\Application\DTOs\AnecfDTO;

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
