<?php

namespace Application\Assemblers;

use Application\DTOs\SenderDTO;
use Infrastructure\Adapters\SimpleXmlAdapter;

class SenderAssembler
{
    /**
     * Create a new class instance.
     */
    public function __construct(protected SimpleXmlAdapter $simpleXmlAdapter)
    {
        //
    }

    public function fromSignedXml(string $signedXml): SenderDTO
    {
        $this->simpleXmlAdapter->loadData($signedXml);

        return new SenderDTO(
            $this->simpleXmlAdapter->getSenderIdentification(),
            $this->simpleXmlAdapter->getSenderCorporateName(),
            $this->simpleXmlAdapter->getSenderAddress()
        );
    }
}
