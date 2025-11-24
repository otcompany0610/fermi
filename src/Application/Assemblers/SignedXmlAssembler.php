<?php

namespace Application\Assemblers;

use Application\DTOs\SignedXmlDTO;
use Modules\Xml\Infrastructure\Adapters\SimpleXmlAdapter;

class SignedXmlAssembler
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected SimpleXmlAdapter $simpleXmlAdapter
    ) {
        //
    }

    public function fromSignedXml(string $signedXml): SignedXmlDTO
    {
        $this->simpleXmlAdapter->loadData($signedXml);

        return new SignedXmlDTO(
            $signedXml,
            $this->simpleXmlAdapter->getSecurityCode(),
            $this->simpleXmlAdapter->getSecurityCode(),
            $this->simpleXmlAdapter->getSignatureDate(),
        );
    }
}
