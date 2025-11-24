<?php

namespace Application\Assemblers;

use Application\DTOs\BuyerDTO;
use Infrastructure\Adapters\SimpleXmlAdapter;

class BuyerAssembler
{
    /**
     * Create a new class instance.
     */
    public function __construct(protected SimpleXmlAdapter $simpleXmlAdapter)
    {
        //
    }

    public function fromSignedXml(string $signedXml): BuyerDTO
    {
        $this->simpleXmlAdapter->loadData($signedXml);

        return new BuyerDTO(
            $this->simpleXmlAdapter->getBuyerIdentification(),
            $this->simpleXmlAdapter->getBuyerCorporateName(),
            $this->simpleXmlAdapter->getBuyerAddress(),
            $this->simpleXmlAdapter->getBuyerIsForeigner(),
        );
    }
}
